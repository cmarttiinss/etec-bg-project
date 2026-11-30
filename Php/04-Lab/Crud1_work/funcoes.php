<?php
    // Funções auxiliares usadas pelas páginas do sistema

    // Escapa texto antes de mostrar no HTML (evita quebrar a página / XSS)
    function h($valor)
    {
        return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
    }

    // Converte valor para uso seguro dentro de <script>
    function js($valor)
    {
        return json_encode((string)$valor, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE);
    }
?>
