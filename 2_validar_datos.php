<?php
//USANDO POO PARA VALIDAR DATOS EN LOS ARCHIVOS PHP Y EVITAR INYECCIONES SQL
class validador_de_datos
{

    //================================ VALIDACIONES DE NUMEROS ENTEROS =========================================

    //VALIDAR NUMERO ENTERO POSITIVO >=0, CON RETORNO DE TRUE O DIE
    public function entero_pos_mayori_cero_ret(&$numero, $nombre_var)
    {
        // AGREGANDO EL !== false PARA QUE EL NUMERO 0 TAMBIEN SEA ACEPTADO
        if (filter_var($numero, FILTER_VALIDATE_INT, ["options" => ["min_range" => 0, "max_range" => 2147483647]]) !== false) { //VERIFICA QUE SEA UN ENTERO >=0 Y ACEPTABLE PARA INT EN BD
            $numero = (int)$numero; //CONVIRTIENDO ENTERO PARA LA BD
            return true; //SE VALIDO CORRECTAMENTE
        } else {
            // DETENIENDO EL PROCESO SI EL DATO NO ES VALIDO, PARA EVITAR QUE LLEGUE A LA BASE DE DATOS
            die("Error de Seguridad: El dato en la variable '$nombre_var' no es válido o fue alterado.");
        }
    }

    //VALIDAR NUMERO ENTERO POSITIVO >=0, SIN RETORNO DE TRUE O DIE, SOLO MODIFICA LA VARIABLE
    public function entero_pos_mayori_cero(&$numero, $nombre_var)
    {
        // AGREGANDO EL !== false PARA QUE EL NUMERO 0 TAMBIEN SEA ACEPTADO
        if (filter_var($numero, FILTER_VALIDATE_INT, ["options" => ["min_range" => 0, "max_range" => 2147483647]]) !== false) { //VERIFICA QUE SEA UN ENTERO >=0 Y ACEPTABLE PARA INT EN BD
            $numero = (int)$numero; //CONVIRTIENDO ENTERO PARA LA BD
        } else {
            // DETENIENDO EL PROCESO SI EL DATO NO ES VALIDO, PARA EVITAR QUE LLEGUE A LA BASE DE DATOS
            die("Error de Seguridad: El dato en la variable '$nombre_var' no es válido o fue alterado.");
        }
    }

    //================================ VALIDACIONES DE NUMEROS DECIMALES =========================================

    //VALIDAR NUMERO DECIMAL POSITIVO DECIMAL (10,4) >=0, CON RETORNO DE TRUE O DIE
    public function decimal_pos_mayori_cero_ret(&$numero, $nombre_var)
    {
        // AGREGANDO EL !== false PARA QUE EL NUMERO 0 TAMBIEN SEA ACEPTADO
        if (filter_var($numero, FILTER_VALIDATE_FLOAT, ["options" => ["min_range" => 0, "max_range" => 999999.9999]]) !== false) { //VERIFICA QUE SEA UN DECIMAL >=0 Y ACEPTABLE PARA DECIMAL (10,4) EN BD
            $numero = round((float)$numero, 4); //CONVIRTIENDO DECIMAL PARA LA BD, 4 DECIMALES
            return true; //SE VALIDO CORRECTAMENTE
        } else {
            // DETENIENDO EL PROCESO SI EL DATO NO ES VALIDO, PARA EVITAR QUE LLEGUE A LA BASE DE DATOS
            die("Error de Seguridad: El dato en la variable '$nombre_var' no es válido o fue alterado.");
        }
    }

    //VALIDAR NUMERO DECIMAL POSITIVO DECIMAL (10,4) >=0, SIN RETORNO DE TRUE O DIE
    public function decimal_pos_mayori_cero(&$numero, $nombre_var)
    {
        // AGREGANDO EL !== false PARA QUE EL NUMERO 0 TAMBIEN SEA ACEPTADO
        if (filter_var($numero, FILTER_VALIDATE_FLOAT, ["options" => ["min_range" => 0, "max_range" => 999999.9999]]) !== false) { //VERIFICA QUE SEA UN DECIMAL >=0 Y ACEPTABLE PARA DECIMAL (10,4) EN BD
            $numero = round((float)$numero, 4); //CONVIRTIENDO DECIMAL PARA LA BD, 4 DECIMALES
        } else {
            // DETENIENDO EL PROCESO SI EL DATO NO ES VALIDO, PARA EVITAR QUE LLEGUE A LA BASE DE DATOS
            die("Error de Seguridad: El dato en la variable '$nombre_var' no es válido o fue alterado.");
        }
    }

    //================================ VALIDACIONES DE TEXTO =========================================

    //VALIDAR TEXTO CON LONGITUD MAXIMA (NO PUEDE ESTAR VACIO), RETORNA
    public function texto_longmax_nvacio_ret(&$texto, $nombre_var)
    {
        $texto = strip_tags(trim($texto)); //trim ELIMINA ESPACIOS ANTES Y DESPUES DEL TEXTO. strip ELIMINA ETIQUETAS HTML DENTRO DEL TEXTO.
        // CALCULA LA LONGITUD DEL TEXTO EN UTF-8 PARA EVITAR PROBLEMAS CON CARACTERES ESPECIALES
        $longitud = mb_strlen($texto, 'UTF-8');

        if ($longitud > 0 && $longitud <= 50) {
            return true;
        } else {
            // DETENIENDO EL PROCESO
            die("Error de Seguridad: El dato en la variable '$nombre_var' no es válido o fue alterado.");
        }
    }

    //VALIDAR TEXTO CON LONGITUD MAXIMA (NO PUEDE ESTAR VACIO), NO RETORNA
    public function texto_longmax_nvacio(&$texto, $nombre_var)
    {
        $texto = strip_tags(trim($texto)); //trim ELIMINA ESPACIOS ANTES Y DESPUES DEL TEXTO. strip ELIMINA ETIQUETAS HTML DENTRO DEL TEXTO.
        // CALCULA LA LONGITUD DEL TEXTO EN UTF-8 PARA EVITAR PROBLEMAS CON CARACTERES ESPECIALES
        $longitud = mb_strlen($texto, 'UTF-8');

        if ($longitud > 0 && $longitud <= 50) {
            //return true;
        } else {
            // DETENIENDO EL PROCESO
            die("Error de Seguridad: El dato en la variable '$nombre_var' no es válido o fue alterado.");
        }
    }

    //================================ VALIDACION CURP =========================================

    // VALIDAR FORMATO OFICIAL DEL CURP (18 CARACTERES Y ESTRUCTURA CORRECTA) RETORNO
    public function curp_ret(&$curp, $nombre_var)
    {
        // LIMPA DE ESPACIOS AL INICIO Y FINAL, ETIQUETAS HMTL Y EN AUTOMATICO CONVIERTE CADA CARACTER A MAYUSCULAS
        $curp = strtoupper(strip_tags(trim($curp)));

        // EXPRESION MATEMATICA QUE DEFINE CADA CARACTER DEL CURP
        $patron_curp = '/^[A-Z]{4}\d{6}[HMX][A-Z]{2}[A-Z]{3}[0-9A-Z]\d$/';

        //VERIFICA SI EL TEXTO INGRESADO CUMPLE CON EL PATRON MATEMATICO
        if (preg_match($patron_curp, $curp)) {
            return true; //CURP VALIDO
        } else {
            die("Error de Seguridad: El dato en la variable '$nombre_var' no es válido o fue alterado.");
        }
    }

    // VALIDAR FORMATO OFICIAL DEL CURP (18 CARACTERES Y ESTRUCTURA CORRECTA)
    public function curp(&$curp, $nombre_var)
    {
        // LIMPA DE ESPACIOS AL INICIO Y FINAL, ETIQUETAS HMTL Y EN AUTOMATICO CONVIERTE CADA CARACTER A MAYUSCULAS
        $curp = strtoupper(strip_tags(trim($curp)));

        // EXPRESION MATEMATICA QUE DEFINE CADA CARACTER DEL CURP
        $patron_curp = '/^[A-Z]{4}\d{6}[HMX][A-Z]{2}[A-Z]{3}[0-9A-Z]\d$/';

        //VERIFICA SI EL TEXTO INGRESADO CUMPLE CON EL PATRON MATEMATICO
        if (preg_match($patron_curp, $curp)) {
            //return true; //CURP VALIDO
        } else {
            die("Error de Seguridad: El dato en la variable '$nombre_var' no es válido o fue alterado.");
        }
    }
}
