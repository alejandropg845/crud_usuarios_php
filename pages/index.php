<?php

// Agregamos la conexión para usar la variable $pdo
include("../connection.php");

// Obtenemos el valor de acción. Lo obtenemos por medio del atributo name del button
// Le agregamos "" por si no hay valor.
$btn = $_POST["accion"] ?? "";

// Esta variable es exclusivamente para el uso de la acción Modificar, cuando se hace click en el botón Seleccionar.
$idSeleccionado = $_POST["id"] ?? null;

// Obtener los usuarios inicialmente.
$query = $pdo->prepare("SELECT * FROM usuarios");
$query->execute();
$usuarios = $query->fetchAll(PDO::FETCH_ASSOC);

// Mapeamos los valores a las variables
$nombre = $_POST["nombre"] ?? "";
$apellido = $_POST["apellido"] ?? "";
$documento = $_POST["documento"] ?? "";
$contrasena = $_POST["contrasena"] ?? "";

if ($btn == "agregarBtn") {

    // Validamos que todos los campos cuenten con valor aún eliminando espacios vacíos.
    if (empty(trim($nombre)) || empty(trim($apellido)) || empty(trim($documento)) || empty(trim($contrasena))) {
        echo "<br> Faltan datos <br/>";
        return;
    }

    // Hasheamos la contraseña
    $passHash = password_hash($contrasena, PASSWORD_DEFAULT);

    $query = $pdo->prepare(
        "INSERT INTO usuarios (nombre, apellido, documento, contrasena)
        VALUES (?,?,?,?)"
    );

    // Pasamos los argumentos a los campos de la tabla.
    $query->execute([$nombre, $apellido, $documento, $passHash]);

    //Recargamos la página para refrescar cambios.
    header("Location: /PHP_CRUD/pages/index.php");
    exit();
}

// Aquí validamos que la acción contenga la palabra "seleccionarBtn". Esto lo hacemos porque
// el valor enviado por el botón es del formato "seleccionarBtn-<id>", siendo id el del usuario.
if (str_contains($btn, "seleccionarBtn")) {

    // Dividimos por medio de un "-", que fue como lo definimos en el formato.
    $split = explode("-", $btn);

    // El id se encuentra en la división 2, siendo en el arreglo la posición 1.
    $id = $split[1];

    $query = $pdo->prepare("SELECT nombre, apellido, documento FROM usuarios WHERE id = ?");
    $query->execute([$id]);
    $usuario = $query->fetch(PDO::FETCH_ASSOC);

    // Validamos que el usuario exista
    if (!$usuario) {
        echo ("Usuario no existe");
        return;
    }

    // Ingresamos los valores del usuario en los inputs de texto.
    $idSeleccionado = $id;
    $nombre = $usuario["nombre"];
    $apellido = $usuario["apellido"];
    $documento = $usuario["documento"];

} else if (str_contains($btn, "modificarBtn")) {

    // Validar que no falten campos.
    if (empty(trim($nombre)) || empty(trim($apellido)) || empty(trim($documento))) {
        echo "<br> Faltan datos <br/>";
        return;
    }

    // Seguimos las mismas reglas de formato: modificarBtn-<id>
    $split = explode("-", $btn);

    $id = $split[1];

    // Validamos que contenmos con un id. Puede que no lo haya si se hizo click en Modificar sin haber seleccionado antes.
    if (!$id) {
        echo ("Debes seleccionar un usuario a modificar");
        return;
    }

    $query = $pdo->prepare("SELECT id, contrasena FROM usuarios WHERE id = ?");
    $query->execute([$id]);
    $usuario = $query->fetch(PDO::FETCH_ASSOC);

    // Validar usuario existe
    if (!$usuario) {
        echo ("Usuario no existe");
        return;
    }

    // Le colocamos la contraseña hasheada por default al usuario.
    $nuevaContra = $usuario["contrasena"];

    // Si hay valor en el input de contrasena, cambiamos la contraseña y la hasheamos.
    if (!empty(trim($contrasena))) {
        $nuevaContra = password_hash($contrasena, PASSWORD_DEFAULT);
    }

    // Usamos ? para simplificar la query.
    $query = $pdo->prepare(
        "UPDATE usuarios SET nombre = ?, apellido = ?, documento = ?, contrasena = ?
        WHERE id = ?"
    );

    // Pasamos parámetros y recargamos página para refrescar valores.
    $query->execute([$nombre, $apellido, $documento, $nuevaContra, $id]);
    header("Location: /PHP_CRUD/pages/index.php");
    exit();
   
} else if (str_contains($btn, "eliminarBtn")) {

    // El id se encuentra en la 2da posición del arreglo (1).
    $split = explode("-", $btn);
    $id = $split[1];

    $query = $pdo->prepare(
       "DELETE FROM usuarios WHERE id = ?"
    );

    // Pasamos el id, ejecutamos y recargamos página.
    $query->execute([$id]);
    header("Location: /PHP_CRUD/pages/index.php");
    exit();
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crud Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://kit.fontawesome.com/9e06232a11.js" crossorigin="anonymous"></script>
</head>

<body>

    <div class="container pt-5 d-flex flex-column align-items-center mb-4">

        <form action="" method="post">

            <div class="p-2">
                <label for="nombre"></label>
                <input type="text" id="nombre" name="nombre" placeholder="Nombre" value=<?php echo ($nombre ?? ""); ?>>
            </div>

            <div class="p-2">
                <label for="apellido"></label>
                <input type="text" id="apellido" name="apellido" placeholder="Apellido" value=<?php echo ($apellido ?? ""); ?>>
            </div>

            <div class="p-2">
                <label for="documento"></label>
                <input type="text" id="documento" name="documento" placeholder="Documento" value=<?php echo ($documento ?? ""); ?>>
            </div>

            <div class="p-2">
                <label for="contrasena"></label>
                <input type="text" id="contrasena" name="contrasena" placeholder="Contrasena" value=<?php echo ($contrasena ?? ""); ?>>
            </div>


            <div class="d-flex justify-content-center gap-2">
                <button type="submit"
                    class="border-2 border-0 rounded-2 border-black"
                    style="cursor: pointer;"
                    value="agregarBtn"
                    name="accion">
                    Agregar
                    <i class="fa fa-solid fa-plus"></i>
                </button>
                <button type="submit" name="accion" value="modificarBtn-<?php echo ($idSeleccionado); ?>"
                    class="border-2 border-0 rounded-2 border-black">Modificar</button>
            </div>

        </form>

    </div>


    <div class="container d-flex fs-sm-4 gap-2 flex-wrap">

        <?php foreach ($usuarios as $usuario) { ?>

            <div class="card shadow-sm border mb-2" style="max-width: 250px;">

                <div class="card-body px-4 py-2 text-center">

                    <div class="d-flex flex-column">
                        <p class="fs-6 fw-bold mb-1"><?php echo ($usuario["nombre"]); ?></p>
                        <p class="fs-6 fw-bold mb-0"><?php echo ($usuario["apellido"]); ?></p>
                    </div>

                    <img src="https://img.freepik.com/vector-premium/icono-perfil-avatar-predeterminado-imagen-usuario-redes-sociales-icono-avatar-gris-silueta-perfil-blanco-ilustracion-vectorial_561158-3383.jpg?semt=ais_hybrid&w=740&q=80"
                        alt="usuario imagen" class="rounded-circle mw-400px mx-auto d-block mb-3"
                        style="width: 80px; height: 80px; object-fit: cover;">

                    <div class="d-flex flex-column text-start">
                        <p class="fs-6 mb-2"><strong>Documento:</strong> <span><?php echo ($usuario["documento"]) ?></span></p>
                        <p class="fs-6 mb-0 d-flex align-items-center gap-1"><strong>Contraseña:</strong>
                            <span class="c-pointer text-truncate d-inline-block w-50" style="max-width: 200px;">
                                <?php echo ($usuario["contrasena"]); ?>
                            </span>
                        </p>
                    </div>

                    <div class="d-flex align-items-center justify-content-center gap-2">
                        <form action="" method="post">
                            <button type="submit" name="accion" value="eliminarBtn-<?php echo ($usuario["id"]); ?>" style="font-size: 13px;" class="border-2 border-black rounded-2 mt-2">Eliminar</button>
                        </form>
                        <form action="" method="post">
                            <button type="submit" name="accion" value="seleccionarBtn-<?php echo ($usuario["id"]); ?>" style="font-size: 13px;" class="border-2 border-black rounded-2 mt-2">Seleccionar</button>
                        </form>
                    </div>

                </div>

            </div>

        <?php } ?>

    </div>


</body>

</html>