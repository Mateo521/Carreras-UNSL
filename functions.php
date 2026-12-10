<?php


function mi_script_header()
{
    wp_enqueue_script(
        'mi-script',
        get_template_directory_uri() . '/js/a11y-toolbar-master/js/a11y-custom.js',
        array(),
        null,
        true
    );

    wp_localize_script('mi-script', 'miThemeData', array(
        'imgAccesibilidad' => get_template_directory_uri() . '/imagenes/accesibilidad-blanco.png'
    ));
}
add_action('wp_enqueue_scripts', 'mi_script_header');



function unsl_registrar_cpt_taxonomias()
{


    $labels_carrera = array(
        'name'                  => 'Carreras',
        'singular_name'         => 'Carrera',
        'menu_name'             => 'Carreras',
        'name_admin_bar'        => 'Carrera',
        'add_new'               => 'Añadir Nueva',
        'add_new_item'          => 'Añadir Nueva Carrera',
        'new_item'              => 'Nueva Carrera',
        'edit_item'             => 'Editar Carrera',
        'view_item'             => 'Ver Carrera',
        'all_items'             => 'Todas las Carreras',
        'search_items'          => 'Buscar Carreras',
        'not_found'             => 'No se encontraron carreras.',
        'not_found_in_trash'    => 'No se encontraron carreras en la papelera.'
    );

    $args_carrera = array(
        'labels'             => $labels_carrera,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'carreras'),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-welcome-learn-more',

        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt'),
        'show_in_rest'       => true
    );

    register_post_type('carrera', $args_carrera);


    $labels_nivel = array(
        'name'              => 'Niveles Académicos',
        'singular_name'     => 'Nivel Académico',
        'search_items'      => 'Buscar Niveles',
        'all_items'         => 'Todos los Niveles',
        'edit_item'         => 'Editar Nivel',
        'update_item'       => 'Actualizar Nivel',
        'add_new_item'      => 'Añadir Nuevo Nivel',
        'new_item_name'     => 'Nuevo Nombre de Nivel',
        'menu_name'         => 'Niveles',
    );
    register_taxonomy('nivel', array('carrera'), array(
        'hierarchical'      => true,
        'labels'            => $labels_nivel,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'nivel'),
        'show_in_rest'      => true
    ));


    $labels_facultad = array(
        'name'              => 'Facultades',
        'singular_name'     => 'Facultad',
        'menu_name'         => 'Facultades',
    );
    register_taxonomy('facultad', array('carrera'), array(
        'hierarchical'      => true,
        'labels'            => $labels_facultad,
        'show_ui'           => true,
        'show_admin_column' => true,
        'rewrite'           => array('slug' => 'unidad-academica'),
        'show_in_rest'      => true
    ));

    $labels_sede = array(
        'name'              => 'Sedes',
        'singular_name'     => 'Sede',
        'menu_name'         => 'Sedes',
    );
    register_taxonomy('sede', array('carrera'), array(
        'hierarchical'      => true,
        'labels'            => $labels_sede,
        'show_ui'           => true,
        'show_admin_column' => true,
        'rewrite'           => array('slug' => 'sede'),
        'show_in_rest'      => true
    ));


    $labels_modalidad = array(
        'name'              => 'Modalidades',
        'singular_name'     => 'Modalidad',
        'menu_name'         => 'Modalidades',
    );
    register_taxonomy('modalidad', array('carrera'), array(
        'hierarchical'      => true,
        'labels'            => $labels_modalidad,
        'show_ui'           => true,
        'show_admin_column' => true,
        'rewrite'           => array('slug' => 'modalidad'),
        'show_in_rest'      => true
    ));
}

add_action('init', 'unsl_registrar_cpt_taxonomias', 0);








add_action('template_redirect', 'unsl_legacy_url_redirects');

function unsl_legacy_url_redirects()
{
    $request_uri = $_SERVER['REQUEST_URI'];
    $path = parse_url($request_uri, PHP_URL_PATH);
    $path = rtrim($path, '/');

    if (preg_match('#(?:^|/)preinscripcion-online$#i', $path)) {
        wp_safe_redirect(home_url('/preinscripcion/'), 301);
        exit;
    }

    $path = preg_replace('#(/page)?/\d+$#i', '', $path);

    $redirects = [
    
        '/facultades'                 => '/unidades-academicas/',

    
        '/facultades/fqbyf'           => '/unidad-academica/fqbyf/',
        '/facultades/fcfmyn'          => '/unidad-academica/fcfmyn/',
        '/facultades/fica'            => '/unidad-academica/fica/',
        '/facultades/fcejs'           => '/unidad-academica/fcejs/',
        '/facultades/fch'             => '/unidad-academica/fch/',
        '/facultades/fapsi'           => '/unidad-academica/fapsi/',
        '/facultades/fcs'             => '/unidad-academica/fcs/',
        '/facultades/ftu'             => '/unidad-academica/ftu/',
        '/facultades/ipau'            => '/unidad-academica/ipau/',

    
        '/sedes/san-luis'             => '/carreras/?sede=san-luis',
        '/sedes/merlo'                => '/carreras/?sede=merlo',
        '/sedes/villa-mercedes'       => '/carreras/?sede=villa-mercedes',

        
        '/tipo-carrera'               => '/carreras/',
        '/tipo-carrera/licenciaturas' => '/carreras/?tipo-de-profesion=licenciatura',
        '/tipo-carrera/ingenierias'   => '/carreras/?tipo-de-profesion=ingenieria',
        '/tipo-carrera/profesorados'  => '/carreras/?tipo-de-profesion=profesorado',
        '/tipo-carrera/tecnicaturas'  => '/carreras/?tipo-de-profesion=tecnicatura',

    
        '/pages/preinscripcion'       => '/preinscripcion/',
        '/preinscripcion-online'      => '/preinscripcion/',

        
        '/carreras/prof-mat'          => '/carreras/profesorado-en-matematica/',
        '/carreras/lic-bioquimica'    => '/carreras/licenciatura-en-bioquimica/',
        '/carreras/tec-min'           => '/carreras/tecnicatura-universitaria-en-mineria/',
        '/carreras/prof-quim'         => '/carreras/profesorado-universitario-en-quimica/',
        '/carreras/lic-fisica'        => '/carreras/licenciatura-en-fisica/',
        '/carreras/lic-enferm'        => '/carreras/licenciatura-en-enfermeria/',
        '/carreras/lic-kine'          => '/carreras/licenciatura-en-kinesiologia-y-fisiatria/',
        '/carreras/ing-quimica'       => '/carreras/ingenieria-quimica/',
        '/carreras/lic-quim'          => '/carreras/licenciatura-en-quimica/',
        '/carreras/tec-telecom'       => '/carreras/tecnicatura-universitaria-en-telecomunicaciones/',
        '/carreras/prof-letras'       => '/carreras/profesorado-universitario-en-letras/',
        '/carreras/tec-web'           => '/carreras/tecnicatura-universitaria-en-web/',
        '/carreras/lic-psico'         => '/carreras/licenciatura-en-psicologia/',
        '/carreras/tec-foto/'         => '/carreras/tecnicatura-universitaria-en-fotografia',
        '/carreras/lic-periodismo'    => '/carreras/licenciatura-en-periodismo/',
        '/carreras/guia-turismo'      => '/carreras/guia-universitario-de-turismo/',
        '/carreras/tec-parques'       => '/carreras/tecnicatura-universitaria-en-parques-jardines-y-floricultura/',
        '/carreras/tec-redes-comp'    => '/carreras/tecnicatura-universitaria-en-redes-de-computadoras/',
        '/carreras/tec-ob-via'        => '/carreras/tecnicatura-universitaria-en-obras-viales/',
        '/carreras/lic-trab-social'   => '/carreras/licenciatura-en-trabajo-social/',
        '/carreras/tec-gest-hotelera' => '/carreras/tecnicatura-universitaria-en-gestion-hotelera/',
        '/carreras/prof-univ-teatro'  => '/carreras/profesorado-universitario-en-teatro/',
        '/carreras/lic-cs-mat'        => '/carreras/licenciatura-en-ciencias-matematicas/',
        '/carreras/tec-mantenim-ind'  => '/carreras/tecnicatura-universitaria-en-mantenimiento-industrial/',
        '/carreras/lic-cs-geo'        => '/carreras/licenciatura-en-ciencias-geologicas/',
        '/carreras/tec-acom-terap'    => '/carreras/tecnicatura-universitaria-en-acompanamiento-terapeutico/',
        '/carreras/ing-electronica-osd' => '/carreras/ingenieria-electronica-con-orientacion-en-sistemas-digitales/',
        '/carreras/lic-cs-comp'       => '/carreras/licenciatura-en-ciencias-de-la-computacion/',
        '/carreras/lic-hig-seg'       => '/carreras/licenciatura-en-higiene-y-seguridad-ciclo-de-complementacion-curricular/',
        '/carreras/lic-en-bromatologia' => '/carreras/licenciatura-en-bromatologia/',
        '/carreras/tec-prod-plantas'  => '/carreras/tecnicatura-universitaria-en-produccion-de-plantas-aromaticas/',
        '/carreras/tec-prod-musical'  => '/carreras/tecnicatura-universitaria-en-produccion-musical/',
        '/carreras/prof-edu-primaria' => '/carreras/profesorado-universitario-en-educacion-primaria/',
        '/carreras/lic-cs-tec-alim'   => '/carreras/licenciatura-en-ciencia-y-tecnologia-de-los-alimentos/',
        '/carreras/lic-prod-radio-tv' => '/carreras/licenciatura-en-produccion-de-radio-y-television/',
        '/carreras/tec-adm-gest-univ' => '/carreras/tecnicatura-universitaria-en-gestion-turistica/',
        '/carreras/tec-gest-org-depor' => '/carreras/tecnicatura-universitaria-en-gestion-de-organizaciones-deportivas/',
        '/carreras/tec-univ-t-sig'     => '/carreras/tecnicatura-universitaria-en-teledeteccion-y-sistemas-de-informacion-geografica-t-sig/',
        '/carreras/prof-musica-pop'   => '/carreras/profesorado-universitario-en-musica-popular-latinoamericana/'
    ];

    if (array_key_exists($path, $redirects)) {
        wp_redirect(home_url($redirects[$path]), 301);
        exit;
    }
}




add_action('rest_api_init', function () {
    register_rest_field('carrera', 'tipo_nivel', array(
        'get_callback' => function ($carrera_arr) {

            $terminos = wp_get_post_terms($carrera_arr['id'], 'nivel');

            if (!empty($terminos) && !is_wp_error($terminos)) {

                return strtolower($terminos[0]->name);
            }



            return 'general';
        }
    ));
});

add_filter('wpseo_metadesc', 'dinamizar_meta_desc_carreras');

function dinamizar_meta_desc_carreras($desc)
{

    if (is_singular('carrera')) {
        $titulo_otorgado = get_field('titulo_otorgado') ?: get_the_title(); //
        $duracion = get_field('duracion_carrera') ?: 'duración no especificada';


        $nueva_desc = "Estudiá para ser " . esc_attr($titulo_otorgado) . " en la UNSL. Formación de " . esc_attr($duracion) . ". Conocé los alcances del título, modalidad y el plan de estudios completo.";


        return wp_trim_words($nueva_desc, 25, '...');
    }
    return $desc;
}
