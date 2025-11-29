<h1>Editar Razas</h1>
<form action="<?= BASE_URL ?>/razas/actualizar/<?= $razas->Id; ?>" method="POST">
    Nombre: <input name="nombre" value="<?= $razas->Nombre; ?>"> <br>
   
    
  
    
    <button type="submit">Actualizar</button>
</form>
