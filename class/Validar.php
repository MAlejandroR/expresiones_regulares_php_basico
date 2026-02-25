<?php

namespace Validar;

class Validar
{
    static  public function validar_expresion_regular(string $patron, string $cadena){
        return  preg_match("/$patron/", $cadena);
    }

}