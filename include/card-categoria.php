<?php
function renderCardCategoria($titulo, $texto, $link) {
    ?>
    <section class="card card-categoria">
        <h2 class="card-header"><?php echo htmlspecialchars($titulo); ?></h2>
        <div class="card-body">
            <h3>Artigo em destaque</h3>
            <p><?php echo htmlspecialchars($texto); ?></p>
            <a class="btn-leia-mais" href="<?php echo htmlspecialchars($link); ?>">Leia Mais</a>

            <h4 class="mais-artigos-title">Mais Artigos</h4>
            <ul class="mais-artigos-list">
                <li>Donec ac elit</li>
                <li>Lorem ipsum amet</li>
                <li>Donec ac elit</li>
                <li>Lorem ipsum amet</li>
            </ul>
        </div>
    </section>
    <?php