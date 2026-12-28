<?php drawCabecalhoPagina('Estado dos equipamentos', 'Vê o que está disponível ou em manutenção antes de vires treinar.'); ?>

<!-- Filtros por estado e por sala: o formulário está em drawFiltroEquipamentos() (common.php) -->
<?php drawFiltroEquipamentos('equipamentos.php', $salas, $estadosEquipamento, $filtroEstado, $filtroSala); ?>

<!-- Verifica se há equipamentos para mostrar ou se a lista está vazia -->
<?php if (empty($equipamentos)) { ?>
    <p>Nenhum equipamento encontrado.</p>

<?php } else { ?>
    <table>
        <thead>
            <tr>
                <th>Equipamento</th>
                <th>Sala</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($equipamentos as $q) { ?>
                <tr>
                    <td><?= e($q['nome']) ?></td>
                    <td><?= e($q['sala']) ?></td>
                    <td><?php drawEstadoEquipamento($q['estado']); ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

<?php } ?>
