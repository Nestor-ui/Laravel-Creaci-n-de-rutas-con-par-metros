<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';

Route::get('/hola', function () {
    return 'Hola mundo';
});


Route::get('/usuarios', function () {
    return 'Listado de usuarios';
});

Route::post('/usuarios', function () {
    return 'Crear usuario';
});

Route::put('/usuarios/1', function () {
    return 'Actualizar usuario';
});

Route::delete('/usuarios/1', function () {
    return 'Eliminar usuario';
});

Route::get('/saludo', function () {
    return '<h1>Bienvenido</h1><p>Esta es mi primera página.</p>';
});

Route::get('/api/usuario', function () {
    return [
        'nombre' => 'Nestor',
        'email' => 'Nestor@class.edu'
    ];
});


Route::get('/categorias', function () {

    $categorias = json_decode(json_encode([
        [
            "codigo" => "A02",
            "categoria" => "Medicamentos para el tratamiento de Trastornos causados por Ácidos"
        ],
        [
            "codigo" => "A03",
            "categoria" => "Medicamentos contra Trastornos Funcionales Gastrointestinales"
        ],
        [
            "codigo" => "A04",
            "categoria" => "Medicamentos Antieméticos y Antinauseosos"
        ],
        [
            "codigo" => "A06",
            "categoria" => "Medicamentos para el Estreñimiento"
        ],
        [
            "codigo" => "A07",
            "categoria" => "Medicamentos Antidiarreicos, Antiinflamatorios y Antiinfecciosos Intestinales"
        ],
        [
            "codigo" => "A10",
            "categoria" => "Medicamentos usados en Diabetes"
        ],
        [
            "codigo" => "A11",
            "categoria" => "Vitaminas"
        ],
        [
            "codigo" => "A12",
            "categoria" => "Suplementos Minerales"
        ]
    ]));

    echo "<h2>Listado de Categorías</h2>";

    echo "<table border='1' cellpadding='8' cellspacing='0'>";
    echo "<tr style='background-color:#d9edf7;'>";
    echo "<th>Código</th>";
    echo "<th>Categoría</th>";
    echo "</tr>";

    foreach ($categorias as $categoria) {
        echo "<tr>";
        echo "<td>$categoria->codigo</td>";
        echo "<td>$categoria->categoria</td>";
        echo "</tr>";
    }

    echo "</table>";

});


Route::get('/medicamentos', function () {

    $medicamentos = json_decode(json_encode([
        ["codigo"=>"A02BA02","numero"=>1,"nombre"=>"Ranitidina","dosis"=>"50 mg","forma"=>"Líquidos parenterales","via"=>"IM/IV"],
        ["codigo"=>"A02BA03","numero"=>2,"nombre"=>"Famotidina","dosis"=>"40 mg","forma"=>"Sólidos orales","via"=>"VO"],
        ["codigo"=>"A02BC01","numero"=>3,"nombre"=>"Omeprazol","dosis"=>"20 mg","forma"=>"Sólidos orales","via"=>"VO"],
        ["codigo"=>"A02BC01","numero"=>4,"nombre"=>"Omeprazol","dosis"=>"40 mg","forma"=>"Sólidos parenterales","via"=>"IV"],
        ["codigo"=>"A03BA01","numero"=>1,"nombre"=>"Atropina (Sulfato)","dosis"=>"0.5–1 mg/mL","forma"=>"Líquidos parenterales","via"=>"SC/IM/IV"],
        ["codigo"=>"A03BA03","numero"=>2,"nombre"=>"Hiosciamina (bromuro de n-butil hioscina)","dosis"=>"10 mg","forma"=>"Sólidos orales","via"=>"VO"],
        ["codigo"=>"A03BA03","numero"=>3,"nombre"=>"Hiosciamina (bromuro de n-butil hioscina)","dosis"=>"20 mg/mL","forma"=>"Líquidos parenterales","via"=>"IM/IV"],
        ["codigo"=>"A03FA01","numero"=>4,"nombre"=>"Metoclopramida (clorhidrato)","dosis"=>"5 mg/mL","forma"=>"Líquidos parenterales","via"=>"IM/IV"],
        ["codigo"=>"A03FA01","numero"=>5,"nombre"=>"Metoclopramida (clorhidrato)","dosis"=>"10 mg","forma"=>"Sólidos orales","via"=>"VO"],
        ["codigo"=>"A04AA01","numero"=>1,"nombre"=>"Ondansetron","dosis"=>"8 mg","forma"=>"Sólidos orales","via"=>"VO"],
        ["codigo"=>"A04AA01","numero"=>2,"nombre"=>"Ondansetron","dosis"=>"2 mg/mL","forma"=>"Líquidos parenterales","via"=>"IV"],
        ["codigo"=>"A04AA02","numero"=>3,"nombre"=>"Granisetron","dosis"=>"1 mg","forma"=>"Sólidos orales","via"=>"VO"],
        ["codigo"=>"A04AA02","numero"=>4,"nombre"=>"Granisetron","dosis"=>"1 mg/mL","forma"=>"Líquidos parenterales","via"=>"IV"],
        ["codigo"=>"R06AA11","numero"=>5,"nombre"=>"Dimenhidrinato","dosis"=>"50 mg","forma"=>"Sólidos orales","via"=>"VO"],
        ["codigo"=>"R06AA11","numero"=>6,"nombre"=>"Dimenhidrinato","dosis"=>"50 mg/mL","forma"=>"Líquidos parenterales","via"=>"IM/IV"]
    ]));

    echo "<h2>Listado de Medicamentos</h2>";

    echo "<table border='1' cellpadding='8' cellspacing='0'>";
    echo "<tr style='background-color:#d9edf7;'>";
    echo "<th>Código</th>";
    echo "<th>N°</th>";
    echo "<th>Nombre</th>";
    echo "<th>Dosis</th>";
    echo "<th>Forma farmacéutica</th>";
    echo "<th>Vía de administración</th>";
    echo "</tr>";

    foreach ($medicamentos as $medicamento) {
        echo "<tr>";
        echo "<td>$medicamento->codigo</td>";
        echo "<td>$medicamento->numero</td>";
        echo "<td>$medicamento->nombre</td>";
        echo "<td>$medicamento->dosis</td>";
        echo "<td>$medicamento->forma</td>";
        echo "<td>$medicamento->via</td>";
        echo "</tr>";
    }

    echo "</table>";

});

Route::get('/clientes/vip', function () {

    // Creamos la lista de clientes
    $clientes = [
        (object)[
            'id' => 1,
            'nombre' => 'Nestor Serpas',
            'telefono' => '+503 78990056',
            'puntos_acumulados' => 15
        ],
        (object)[
            'id' => 2,
            'nombre' => 'Diego Perez',
            'telefono' => '+503 89004536',
            'puntos_acumulados' => 29
        ],
        (object)[
            'id' => 3,
            'nombre' => 'Lucy Irene',
            'telefono' => '+503 89092346',
            'puntos_acumulados' => 20
        ]
    ];

    // Creamos la tabla con los registros del cliente de forma dinámica
    $html = '
        <h2>Clientes VIP</h2>

        <table border=1 cellspacing=0>
            <thead>
                <tr>
                    <th>ID CLIENTE</th>
                    <th>NOMBRE</th>
                    <th>TELÉFONO</th>
                    <th>PUNTOS ACUMULADOS</th>
                </tr>
            </thead>

            <tbody>
    ';

    foreach ($clientes as $cliente) {

        $html .= "
            <tr>
                <td>$cliente->id</td>
                <td>$cliente->nombre</td>
                <td>$cliente->telefono</td>
                <td>$cliente->puntos_acumulados</td>
            </tr>
        ";

    }

    $html .= '
            </tbody>
        </table>
    ';

    echo $html;

});

Route::get('/proveedores/internacionales', function () {

    // Creamos la lista de clientes
    $proveedores = [
        (object)[
            'empresa' => 'DocMed',
            'pais_origen' => 'Alemania',
            'medicamento_principal' => 'paracetamol',
            'tiempo_entrega_dias' => 15
        ],
          (object)[
            'empresa' => 'MacMedod',
            'pais_origen' => 'Italia',
            'medicamento_principal' => 'Virogrip',
            'tiempo_entrega_dias' => 28
        ],
          (object)[
            'empresa' => 'Fortimal',
            'pais_origen' => 'España',
            'medicamento_principal' => 'Cetaminofen',
            'tiempo_entrega_dias' => 15
        ],
    ];

    // Creamos la tabla con los registros del cliente de forma dinámica
    $html = '
        <h2>Proveedores internacionales</h2>

        <table border=1 cellspacing=0>
            <thead>
                <tr>
                    <th>Empresa</th>
                    <th>Pais origen</th>
                    <th>medicamento principal</th>
                    <th>tiempo de entrega dias</th>
                </tr>
            </thead>

            <tbody>
    ';

    foreach ($proveedores as $proveedor) {
           $tiempo_entrega_dias = $proveedor->tiempo_entrega_dias;

        if ($proveedor->tiempo_entrega_dias > 15) {
            $tiempo_entrega_dias .= " (Demora Crítica)";
        }


        $html .= "
            <tr>
                <td>$proveedor->empresa</td>
                <td>$proveedor->pais_origen</td>
                <td>$proveedor->medicamento_principal</td>
                <td>$tiempo_entrega_dias</td>
            </tr>
        ";

    }

    $html .= '
            </tbody>
        </table>
    ';

    echo $html;

});

Route::get('/lotes/inventarios', function () {

    // Creamos la lista de clientes
      $lotes = [
        (object)[
            'codigo_lote' => 'LT001',
            'nombre_medicamento' => 'Insulina',
            'cantidad_cajas' => 35,
            'temperatura_requerida_celsius' => 4
        ],
        (object)[
            'codigo_lote' => 'LT002',
            'nombre_medicamento' => 'Paracetamol',
            'cantidad_cajas' => 80,
            'temperatura_requerida_celsius' => 25
        ],
        (object)[
            'codigo_lote' => 'LT003',
            'nombre_medicamento' => 'Vacuna COVID',
            'cantidad_cajas' => 50,
            'temperatura_requerida_celsius' => 2
        ]
    ];

    // Creamos la tabla con los registros del cliente de forma dinámica
    $html = '
        <h2>Inventario de lotes </h2>

        <table border=1 cellspacing=0>
            <thead>
                <tr>
                    <th>codigo lote</th>
                    <th>medicamento</th>
                    <th>cantidad cajas</th>
                    <th>temperatura requerida</th>
                </tr>
            </thead>

            <tbody>
    ';

    foreach ($lotes as $lote) {
           $medicamento = $lote->nombre_medicamento;

        if ($lote->temperatura_requerida_celsius <=5) {
            $medicamento .= " (Requiere Cadena de Frío)";
        }


        $html .= "
            <tr>
                <td>$lote->codigo_lote</td>
                <td>$medicamento</td>
                <td>$lote->cantidad_cajas</td>
                <td>$lote->temperatura_requerida_celsius </td>
            </tr>
        ";

    }

    $html .= '
            </tbody>
        </table>
    ';

    echo $html;

  
});

Route::get('/facturas/clientes/historial', function () {

    // Creamos la lista de clientes
    $historiales = [
        (object)[
            'num_facturas' => 'FT001',
            'cliente' => 'Pedro',
            'fecha_emision' => '20/6/2024',
            'total_pagar' => 4,
            'estado'=> 'Pagada'
        ],
        (object)[
            'num_facturas' => 'FT002',
            'cliente' => 'Lucas',
            'fecha_emision' => '2/2/2023',
            'total_pagar' => 12,
            'estado'=> 'pendiente'
        ],
        (object)[
            'num_facturas' => 'FT003',
            'cliente' => 'Diego',
            'fecha_emision' => '26/12/2025',
            'total_pagar' => 24,
            'estado'=> 'pendiente'
        ]
    ];

    // Creamos la tabla con los registros del cliente de forma dinámica
    $html = '
        <h2>Historial de clientes </h2>

        <table border=1 cellspacing=0 cellpadding=5>
            <thead>
                <tr>
                    <th>Número de Factura</th>
                    <th>Cliente</th>
                    <th>Fecha Emisión</th>
                    <th>Total a Pagar</th>
                    <th>Estado</th>
                </tr>
            </thead>

            <tbody>
    ';

    foreach ($historiales as $historial) {
        
        // CORRECCIÓN: Copiamos bien el nombre de la propiedad 'estado' y usamos comillas.
        // strtolower ayuda a comparar sin importar si viene como "pendiente" o "Pendiente".
        if (strtolower($historial->estado) == 'pendiente') { 
             $estado_visual = '<b style="color:red;">PENDIENTE DE COBRO </b>';
        } else {
            $estado_visual = '<b style="color:green;">PAGADA</b>';
        }

        $html .= "
            <tr>
                <td>$historial->num_facturas</td>
                <td>$historial->cliente</td>
                <td>$historial->fecha_emision</td>
                <td>$$historial->total_pagar</td>
                <td>$estado_visual</td>
            </tr>
        ";
    }

    $html .= '
            </tbody>
        </table>
    ';

    echo $html;
});


Route::get('/facturas/clientes/detalle/{numero}', function ($numero) {
    $historiales = [
        (object)[
            'num_facturas' => 'FT001',
            'cliente' => 'Pedro',
            'fecha_emision' => '20/6/2024',
            'total_pagar' => 4,
            'estado'=> 'Pagada'
        ],
        (object)[
            'num_facturas' => 'FT002',
            'cliente' => 'Lucas',
            'fecha_emision' => '2/2/2023',
            'total_pagar' => 12,
            'estado'=> 'pendiente'
        ],
        (object)[
            'num_facturas' => 'FT003',
            'cliente' => 'Diego',
            'fecha_emision' => '26/12/2025',
            'total_pagar' => 24,
            'estado'=> 'pendiente'
        ]
    ];
    $factura_encontrada = null;
    
    foreach ($historiales as $historial) {
        if ($historial->num_facturas === $numero) {
            $factura_encontrada = $historial;
            break; 
        }
    }
    if ($factura_encontrada !== null) {
        if (strtolower($factura_encontrada->estado) == 'pendiente') { 
            $estado_visual = '<b style="color:red;">PENDIENTE DE COBRO</b>';
        } else {
            $estado_visual = '<b style="color:green;">PAGADA</b>';
        }

        $html = "
            <div>
                <h2>Ficha de Factura</h2>
                <ul>
                    <li><strong>Número de Factura:</strong> $factura_encontrada->num_facturas</li>
                    <li><strong>Cliente:</strong> $factura_encontrada->cliente</li>
                    <li><strong>Fecha de Emisión:</strong> $factura_encontrada->fecha_emision</li>
                    <li><strong>Total a Pagar:</strong> $$factura_encontrada->total_pagar</li>
                    <li><strong>Estado:</strong> $estado_visual</li>
                </ul>
            </div>
        ";
    } else {
        $html = "<h1>Factura No Encontrada</h1>";
    }

    echo $html;
});