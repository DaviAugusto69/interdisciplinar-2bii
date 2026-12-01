<?php
$messages = [
    'redeemed' => 'Recompensa resgatada!',
    'equipped' => 'Avatar aplicado ao seu perfil.',
    'reset' => 'O avatar voltou a mostrar suas iniciais.',
    'owned' => 'Esta recompensa já está na sua coleção.',
    'insufficient' => 'Você ainda não tem pontos suficientes.',
    'unavailable' => 'Essa recompensa não está disponível para esta ação.',
];
$inCollection = static fn (array $item): bool => $item['awarded_at'] !== null;
$groups = [
    'catalogo' => ['Catálogo', 'Nenhuma recompensa disponível para resgate.', array_filter($items, static fn ($item) => !$inCollection($item))],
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
            <div class="profile-panel mb-3" role="status"><?= e($messages[$status]) ?></div>
        <?php endif; ?>

        <section class="profile-panel mb-4" aria-labelledby="balance-title">
            <h2 class="profile-panel-title" id="balance-title"><i class="bi bi-stars" aria-hidden="true"></i> <?= e(number_format($balance, 0, ',', '.')) ?> pontos disponíveis</h2>
            <p class="mb-2">Conclua atividades para ganhar pontos e troque-os por itens para seu perfil.</p>
            <a href="<?= e(url('pages/painel')) ?>">Ver meu progresso</a>
        </section>

        <?php foreach ($groups as $section => [$heading, $empty, $rewards]): ?>
            <section class="mb-4" aria-labelledby="<?= e($section) ?>">
                <h2 class="h3 mb-3" id="<?= e($section) ?>"><?= e($heading) ?></h2>
                <?php if (!$rewards): ?>
                    <p><?= e($empty) ?></p>
                <?php endif; ?>
                <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
                    <?php foreach ($rewards as $item): ?>
                        <?php
                        $owned = $inCollection($item);
                        $avatar = $item['kind'] === 'avatar';
                        $affordable = $balance >= (int) $item['required_points'];
                        ?>
                        <div class="col">
                            <article class="profile-panel h-100 d-flex flex-column align-items-start">
                                <span class="profile-list-icon mb-3"><i class="bi bi-<?= e($item['icon']) ?> fs-4" aria-hidden="true"></i></span>
                                <span class="profile-role mb-2"><?= e(\App\Models\Reward::TYPES[$item['kind']]) ?></span>
                                <h3 class="h5"><?= e($item['name']) ?></h3>
                                <p><?= e($item['description']) ?></p>
                                <div class="mt-auto">
                                    <?php if (!$owned): ?>
                                        <p class="fw-bold mb-2"><?= e($item['required_points']) ?> pontos</p>
                                    <?php endif; ?>
                                    <?php if (!$owned || $avatar): ?>
                                        <form method="post" action="<?= e(url('pages/rewardAction')) ?>">
                                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                            <input type="hidden" name="reward_id" value="<?= e($item['id']) ?>">
                                            <?php if (!$owned): ?>
                                                <button class="btn btn-primary" type="submit" name="action" value="redeem" <?= $affordable ? '' : 'disabled' ?>><?= $affordable ? 'Resgatar' : 'Pontos insuficientes' ?></button>
                                            <?php elseif ($item['is_equipped']): ?>
                                                <p class="fw-bold mb-2">Em uso no perfil</p>
                                                <button class="btn btn-outline-primary" type="submit" name="action" value="reset">Voltar às iniciais</button>
                                            <?php else: ?>
                                                <button class="btn btn-outline-primary" type="submit" name="action" value="equip">Usar no perfil</button>
                                            <?php endif; ?>
                                        </form>
                                    <?php else: ?>
                                        <span class="fw-bold">Exibida no perfil</span>
                                    <?php endif; ?>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </div>
</section>
