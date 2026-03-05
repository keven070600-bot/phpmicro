<?php
/**
 * View: home
 * Variáveis disponíveis: $title, $message
 */
?>
<div style="background:white; border-radius:8px; padding:2rem; box-shadow:0 1px 4px rgba(0,0,0,.1);">
    <h2 style="margin-bottom:1rem; color:#4f46e5;">
        👋 <?= htmlspecialchars($message ?? 'Bem-vindo ao PhpMicro!') ?>
    </h2>
    <p style="color:#666; line-height:1.6;">
        Seu microframework PHP está funcionando. Edite
        <code style="background:#f0f0f0;padding:2px 6px;border-radius:4px;">routes/web.php</code>
        para adicionar suas rotas.
    </p>
    <ul style="margin-top:1.5rem; padding-left:1.5rem; line-height:2;">
        <li>⚡ Roteamento HTTP</li>
        <li>🧩 Injeção de Dependência</li>
        <li>🔒 Middleware</li>
        <li>📄 Views com templates PHP</li>
    </ul>
</div>
