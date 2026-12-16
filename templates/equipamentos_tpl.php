<?php drawCabecalhoPagina('BioGym · Espaços', 'Estado dos equipamentos', 'Vê o que está disponível ou em manutenção antes de vires treinar.'); ?>

<!-- Filtros por estado e por sala: o formulário está em drawFiltroEquipamentos() (common.php) -->
<?php drawFiltroEquipamentos('equipamentos.php', $salas, $estadosEquipamento, $filtroEstado, $filtroSala); ?>

<!-- Se não houver equipamentos (ou nenhum corresponder aos filtros), mostra uma mensagem vazia -->
<?php if (empty($equipamentos)) { ?>

    <p class="vazio"><?= $temFiltros ? 'Nenhum equipamento corresponde à pesquisa.' : 'Ainda não há equipamentos registados.' ?></p>

<?php } else { ?>
<!-- Contentor com scroll horizontal para não quebrar a tabela em ecrãs mais estreitos -->
    <section class="tabela-scroll">
        <table class="tabela">
            <thead>
                <tr>
                    <th>Equipamento</th>
                    <th>Sala</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($equipamentos as $q) {
                    $estado = estadoEquipamento($q['estado']); ?>
                    <tr>
                        <td><?= e($q['nome']) ?></td>
                        <td><?= e($q['sala']) ?></td>
                        <td><?php drawEstado($estado[0], $estado[1]); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </section>

<?php } ?>
