<?php
$messages = [
    'redeemed' => 'Recompensa resgatada!',
    'badge_redeemed' => 'Insígnia resgatada e adicionada ao seu perfil.',
    'equipped' => 'Recompensa aplicada ao seu perfil.',
    'reset' => 'Recompensa removida da aparência do perfil.',
    'owned' => 'Esta recompensa já está na sua coleção.',
    'insufficient' => 'Você ainda não tem pontos suficientes.',
    'unavailable' => 'Essa recompensa não está disponível para esta ação.',
];
$inCollection = static fn (array $item): bool => $item['awarded_at'] !== null;
$catalog = array_filter($items, static fn ($item) => !$inCollection($item));
$groups = [
    'catalogo-insignias' => ['Insígnias', 'Nenhuma insígnia disponível para resgate.', array_filter($catalog, static fn ($item) => $item['kind'] === 'badge')],
    'catalogo' => ['Avatares e molduras', 'Nenhum avatar ou moldura disponível para resgate.', array_filter($catalog, static fn ($item) => $item['kind'] !== 'badge')],
    'colecao' => ['Minha coleção', 'Suas recompensas resgatadas aparecem aqui.', array_filter($items, $inCollection)],
];
?>
<section class="eda-page profile-shell" id="recompensas" aria-labelledby="rewards-title">
    <div class="profile-workspace">
        <header class="profile-heading">
            <h1 id="rewards-title"><i class="bi bi-gift" aria-hidden="true"></i> Loja de recompensas</h1>
            <a href="<?= e(url('pages/profile')) ?>" class="btn btn-outline-primary">Voltar ao perfil</a>
        </header>

        <?php if (isset($messages[$status])): ?>
            <div class="profile-panel mb-3" role="status">
                <?= e($messages[$status]) ?>
                <?php if ($status === 'badge_redeemed'): ?>
                    <a class="d-inline-block ms-2" href="<?= e(url('pages/profile')) ?>#insignias">Ver minhas insígnias</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <section class="profile-panel rewards-balance" aria-labelledby="balance-title">
            <h2 class="profile-panel-title" id="balance-title"><i class="bi bi-stars" aria-hidden="true"></i> <?= e(number_format($balance, 0, ',', '.')) ?> pontos disponíveis</h2>
            <div class="rewards-balance-content">
                <p>Conclua atividades para ganhar pontos e troque-os por itens para seu perfil.</p>
                <a class="rewards-progress-link" href="<?= e(url('pages/painel')) ?>">
                    <span>Ver meu progresso</span>
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </section>

        <?php foreach ($groups as $section => [$heading, $empty, $rewards]): ?>
            <section class="rewards-section" aria-labelledby="<?= e($section) ?>">
                <h2 class="rewards-section-title" id="<?= e($section) ?>"><?= e($heading) ?></h2>
                <?php if (!$rewards): ?>
                    <p class="rewards-empty"><?= e($empty) ?></p>
                <?php endif; ?>
                <div class="rewards-grid">
                    <?php foreach ($rewards as $item): ?>
                        <?php
                        $owned = $inCollection($item);
                        $frame = $item['kind'] === 'frame';
                        $canEquip = $frame || $item['kind'] === 'avatar';
                        $affordable = $balance >= (int) $item['required_points'];
                        ?>
                        <article class="profile-panel rewards-card">
                            <div class="rewards-card-heading">
                                <span class="profile-list-icon rewards-card-icon<?= $frame ? ' profile-frame' : '' ?>"<?= $frame ? ' data-frame="' . e($item['icon']) . '"' : '' ?>><i class="bi bi-<?= e($item['icon']) ?>" aria-hidden="true"></i></span>
                                <span class="profile-role"><?= e(\App\Models\Reward::TYPES[$item['kind']]) ?></span>
                            </div>
                            <h3 class="rewards-card-title"><?= e($item['name']) ?></h3>
                            <p class="rewards-card-description"><?= e($item['description']) ?></p>
                            <div class="rewards-card-footer">
                                    <?php if (!$owned): ?>
                                        <p class="rewards-card-cost"><?= e($item['required_points']) ?> pontos</p>
                                    <?php endif; ?>
                                    <?php if (!$owned || $canEquip): ?>
                                        <form class="rewards-action-form" method="post" action="<?= e(url('pages/rewardAction')) ?>">
                                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                            <input type="hidden" name="reward_id" value="<?= e($item['id']) ?>">
                                            <?php if (!$owned): ?>
                                                <button class="btn btn-primary" type="submit" name="action" value="redeem" <?= $affordable ? '' : 'disabled' ?>><?= $affordable ? 'Resgatar' : 'Faltam ' . e((int) $item['required_points'] - $balance) . ' pontos' ?></button>
                                            <?php elseif ($item['is_equipped']): ?>
                                                <p class="fw-bold mb-2">Em uso no perfil</p>
                                                <button class="btn btn-outline-primary" type="submit" name="action" value="reset"><?= $frame ? 'Retirar moldura' : 'Retirar avatar' ?></button>
                                            <?php else: ?>
                                                <button class="btn btn-outline-primary" type="submit" name="action" value="equip">Usar no perfil</button>
                                            <?php endif; ?>
                                        </form>
                                    <?php else: ?>
                                        <span class="fw-bold">Exibida no perfil</span>
                                    <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </div>
</section>
