<?php
namespace App\Models;

class Reward
{
    public const TYPES = ['badge' => 'Insígnia', 'avatar' => 'Avatar', 'frame' => 'Moldura'];
    public const ICONS = [
        'award' => 'Medalha', 'shield-check' => 'Escudo', 'stars' => 'Estrelas',
        'robot' => 'Robô', 'rocket-takeoff' => 'Foguete', 'lightbulb' => 'Lâmpada',
        'compass' => 'Bússola', 'bookmark-star' => 'Marcador', 'trophy' => 'Troféu',
    ];

    public static function balance(int $userId): int
    {
        $stmt = Database::connect()->prepare(
            'SELECT COALESCE((SELECT SUM(points_awarded) FROM activity_results
                              WHERE user_id = ? AND completed_at IS NOT NULL), 0)
                  - COALESCE((SELECT SUM(points_spent) FROM user_rewards WHERE user_id = ?), 0)'
        );
        $stmt->execute([$userId, $userId]);
        return (int) $stmt->fetchColumn();
    }

    public static function items(int $userId, bool $includeShop = false): array
    {
        $stmt = Database::connect()->prepare(
            'SELECT r.*, ur.awarded_at, ur.is_equipped FROM rewards r
             LEFT JOIN user_rewards ur ON ur.reward_id = r.id AND ur.user_id = ?
             WHERE ur.user_id IS NOT NULL OR (? = 1 AND r.is_active = 1)
             ORDER BY r.kind, r.required_points, r.id'
        );
        $stmt->execute([$userId, (int) $includeShop]);
        return $stmt->fetchAll();
    }

    public static function redemptions(): array
    {
        return Database::connect()->query(
            'SELECT u.id AS user_id, u.name AS user_name, u.email, r.name AS reward_name,
                    ur.points_spent, ur.awarded_at
             FROM user_rewards ur
             JOIN users u ON u.id = ur.user_id
             JOIN rewards r ON r.id = ur.reward_id
             WHERE ur.redeemed_in_shop = 1 OR ur.points_spent > 0
             ORDER BY ur.awarded_at DESC, ur.user_id DESC, ur.reward_id DESC'
        )->fetchAll();
    }

    public static function change(int $userId, int $rewardId, string $action): string
    {
        $pdo = Database::connect();
        $pdo->beginTransaction();
        try {
            // Use the same user lock as activity submissions and other redemptions.
            $user = $pdo->prepare('SELECT id FROM users WHERE id = ? AND archived_at IS NULL FOR UPDATE');
            $user->execute([$userId]);
            $status = 'unavailable';
            if ($user->fetchColumn()) {
                $status = match ($action) {
                    'redeem' => self::redeem($pdo, $userId, $rewardId),
                    'equip', 'reset' => self::equip($pdo, $userId, $rewardId, $action === 'reset'),
                    default => 'unavailable',
                };
            }
            $pdo->commit();
            return $status;
        } catch (\Throwable $error) {
            $pdo->rollBack();
            throw $error;
        }
    }

    private static function redeem(\PDO $pdo, int $userId, int $rewardId): string
    {
        $stmt = $pdo->prepare('SELECT required_points, kind FROM rewards WHERE id = ? AND is_active = 1 FOR UPDATE');
        $stmt->execute([$rewardId]);
        $reward = $stmt->fetch();
        if ($reward === false) {
            return 'unavailable';
        }
        $cost = (int) $reward['required_points'];
        $stmt = $pdo->prepare('SELECT 1 FROM user_rewards WHERE user_id = ? AND reward_id = ?');
        $stmt->execute([$userId, $rewardId]);
        if ($stmt->fetchColumn()) {
            return 'owned';
        }
        if (self::balance($userId) < $cost) {
            return 'insufficient';
        }
        $pdo->prepare(
            'INSERT INTO user_rewards (user_id, reward_id, points_spent, redeemed_in_shop) VALUES (?, ?, ?, 1)'
        )
            ->execute([$userId, $rewardId, $cost]);
        return $reward['kind'] === 'badge' ? 'badge_redeemed' : 'redeemed';
    }

    private static function equip(\PDO $pdo, int $userId, int $rewardId, bool $reset): string
    {
        $stmt = $pdo->prepare(
            "SELECT r.kind FROM user_rewards ur JOIN rewards r ON r.id = ur.reward_id
             WHERE ur.user_id = ? AND r.id = ? AND r.kind IN ('avatar', 'frame') FOR UPDATE"
        );
        $stmt->execute([$userId, $rewardId]);
        $kind = $stmt->fetchColumn();
        if ($kind === false) {
            return 'unavailable';
        }
        if ($reset) {
            $pdo->prepare('UPDATE user_rewards SET is_equipped = 0 WHERE user_id = ? AND reward_id = ?')
                ->execute([$userId, $rewardId]);
            return 'reset';
        }
        $pdo->prepare(
            'UPDATE user_rewards ur JOIN rewards r ON r.id = ur.reward_id
             SET ur.is_equipped = (ur.reward_id = ?)
             WHERE ur.user_id = ? AND r.kind = ?'
        )->execute([$rewardId, $userId, $kind]);
        return 'equipped';
    }
}
