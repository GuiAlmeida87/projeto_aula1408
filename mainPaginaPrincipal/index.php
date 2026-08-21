```php
<?php
require_once __DIR__ . '/includes/card-categoria.php';
?>
```
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css"></head>
<body>
    
    <div class="page-wrapper">

    <main class="main-content">
            ```php
        <div class="cards-duplas">
             <?php
                renderCardCategoria(
                'Programação',
                'Donec ac elit. Etiam posuere venenatis ante. Nun ullamcorper neque ac justo. Donec id alor purus. Aenean non enim eget diam aliquam tristique. Mauris pellentesque pulvinar dui.',
                'artigo.php'
                );
             ?>
             <?php
                renderCardCategoria(
                'WebDesign',
                'Donec ac elit. Etiam posuere venenatis ante. Nun ullamcorper neque ac justo. Donec id alor purus. Aenean non enim eget diam aliquam tristique. Mauris pellentesque pulvinar dui.',
                'artigo.php'
                );
            ?>
        </div>
        ```
    </main>

    <?php  ?>

</div>


</body>
</html>