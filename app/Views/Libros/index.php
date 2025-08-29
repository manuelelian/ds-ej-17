<h1> Lista de Libros </h1>
<ul>
<?php foreach ($libros as $l): ?>
    <li>
        <?= $l->Id; ?> - 
        <?= $l->Titulo; ?> - 
        <?= $l->Autor; ?> - 
        <?= $l->AnioPublicacion; ?> - 
        <?= $l->Editorial; ?> - 
        <?= $l->Genero; ?>
    </li>
<?php endforeach; ?>
</ul>
