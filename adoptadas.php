<?php
require __DIR__ . '/app/bootstrap.php';
render('adoptadas', ['titulo' => 'Mascotas adoptadas', 'activo' => 'adoptadas', 'lista' => Mascota::adoptadas()]);
