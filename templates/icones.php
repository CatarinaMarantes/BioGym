<?php
// Ícones do site, desenhados em SVG (só os contornos)

function drawIconePainel($icone) {

    $icones = array(

        'jump' =>
        '<circle cx="12" cy="4" r="2"/>
        <path d="M3 8l9 3 9-3
                M12 7v8l-7 6
                M12 15l7 6"/>',

        'boxe' =>
            '<path d="M8 16C5 14 3 11 4 8
                    C4 4 7 2 11 2H15
                    C19 2 21 5 21 9V13
                    L17 17V22H8Z"/>
            <path d="M8 17h9
                    M8 19h9
                    M4 9c3-2 6 0 6 3v2"/>',

        'hiit' =>
            '<path d="M13 2L4 14h7
                    l-1 8 10-13h-8z"/>',

        'pilates' =>
            '<circle cx="12" cy="12" r="9"/>
            <path d="M3 12c5-4 13-4 18 0
                    M12 3c-4 5-4 13 0 18"/>',

        'kettlebell' =>
            '<path d="M8 9V6a4 4 0 0 1 8 0v3"/>
            <path d="M8 9h8
                    c3 2 5 5 5 8
                    0 4-4 5-9 5
                    s-9-1-9-5
                    c0-3 2-6 5-8z"/>',

        'danca' =>
            '<circle cx="14" cy="4" r="2"/>
            <path d="M4 4l5 6 6-2 6-5
                    M12 9l-2 7-6 5
                    M10 16l7 1 3 5"/>',

        'yoga' =>
        '<path d="M12 21C5 21 2 16 2 10
                C7 10 11 14 12 21
                C13 14 17 10 22 10
                C22 16 19 21 12 21Z"/>
        <path d="M8 12C8 8 10 5 12 3
                C14 5 16 8 16 12"/>',

        'bicicleta' =>
            '<circle cx="5.5" cy="17.5" r="3.5"/>
            <circle cx="18.5" cy="17.5" r="3.5"/>
            <path d="M5.5 17.5L10 9l4 8.5H5.5
                    M14 17.5L18 6h-3
                    M8 9h4"/>',

        'musica' =>
            '<path d="M9 18V5l12-2v13"/>
            <ellipse cx="6" cy="18" rx="3" ry="2"/>
            <ellipse cx="18" cy="16" rx="3" ry="2"/>',

        'relogio' =>
            '<circle cx="12" cy="12" r="9"/>
            <path d="M12 7v5l3 2"/>',

        'localizacao' =>
            '<path d="M20 10c0 6-8 12-8 12
                    S4 16 4 10a8 8 0 1 1 16 0Z"/>
            <circle cx="12" cy="10" r="3"/>',

        'calendario' =>
            '<rect x="3" y="5" width="18" height="16" rx="2"/>
             <path d="M16 3v4M8 3v4M3 10h18"/>',

        'inscricoes' =>
            '<rect x="3" y="5" width="18" height="16" rx="2"/>
             <path d="M16 3v4M8 3v4M3 10h18M8 15l3 3 5-5"/>',

        'treino' =>
            '<path d="M6 7v10M3 9v6M18 7v10M21 9v6M6 12h12"/>',

        'avaliacao' =>
            '<path d="M2 12h5l3-8 4 16 3-8h5"/>',

        'plano' =>
            '<rect x="5" y="4" width="14" height="18" rx="2"/>
             <rect x="9" y="2" width="6" height="4" rx="1"/>
             <path d="M9 11h6M9 15h6M9 19h4"/>',

        'equipa' =>
            '<circle cx="9" cy="7" r="3"/>
             <path d="M2 21v-3a7 7 0 0 1 14 0v3
                      M17 4a3 3 0 0 1 0 6
                      M18 14a5 5 0 0 1 4 5v2"/>',

        'equipamento' =>
            '<rect x="3" y="3" width="18" height="18" rx="3"/>
             <path d="M7 12h10M12 7v10"/>',

        'perfil' =>
            '<circle cx="12" cy="8" r="4"/>
             <path d="M4 22v-2a8 8 0 0 1 16 0v2"/>',

        'peso' =>
            '<rect x="3" y="3" width="18" height="18" rx="4"/>
             <path d="M7 9a5 5 0 0 1 10 0M12 9l2-3"/>'
    );

    $desenho = isset($icones[$icone])
        ? $icones[$icone]
        : $icones['perfil'];
    ?>

    <svg viewBox="0 0 24 24"
         width="24"
         height="24"
         fill="none"
         stroke="currentColor"
         stroke-width="1.7"
         stroke-linecap="round"
         stroke-linejoin="round">

        <?= $desenho ?>

    </svg>

<?php }

// Faixa com o ícone da modalidade, no topo dos cartões de aula
// (página de aulas e aulas do treinador)
function drawIlustracaoAula($modalidade) {
    $icones = array(
        'Jump'             => 'jump',
        'Boxe'             => 'boxe',
        'HIIT'             => 'hiit',
        'Musculação'       => 'treino',
        'Pilates'          => 'pilates',
        'Spinning'         => 'bicicleta',
        'Treino Funcional' => 'kettlebell',
        'Yoga'             => 'yoga',
        'Zumba'            => 'danca'
    );
    // Uma modalidade nova (criada pelo administrador) ainda não está na lista acima:
    // usa o ícone genérico de aula de grupo, diferente do da Musculação
    $icone = isset($icones[$modalidade]) ? $icones[$modalidade] : 'equipa'; ?>
<div class="aula-ilustracao">
    <?php drawIconePainel($icone); ?>
</div>
<?php }
