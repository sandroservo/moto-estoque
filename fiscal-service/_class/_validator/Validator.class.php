<?php

/**
 * Classe responsável pela validação de diversos documentos
 *
 * @author Marques Junior
 */

class Validator {
    
    
    public function CPF($Cpf) {
        $CPFDIG = preg_replace('/[^0-9]/', '', $Cpf);

        if (strlen($CPFDIG) != 11):
            return false;
        endif;

        $digitoA = 0;
        $digitoB = 0;

        for ($i = 0, $x = 10; $i <= 8; $i++, $x--) {
            $digitoA += $CPFDIG[$i] * $x;
        }

        for ($i = 0, $x = 11; $i <= 9; $i++, $x--) {
            if (str_repeat($i, 11) == $CPFDIG) {
                return false;
            }
            $digitoB += $CPFDIG[$i] * $x;
        }

        $somaA = (($digitoA % 11) < 2 ) ? 0 : 11 - ($digitoA % 11);
        $somaB = (($digitoB % 11) < 2 ) ? 0 : 11 - ($digitoB % 11);

        if ($somaA != $CPFDIG[9] || $somaB != $CPFDIG[10]) {
            return false;
        } else {
            return true;
        }
    }
    
    public function CNPJ($Cnpj) {
        $CNPJDIG = (string) $Cnpj;
        $CNPJDIG = preg_replace('/[^0-9]/', '', $CNPJDIG);

        if (strlen($CNPJDIG) != 14):
            return false;
        endif;

        $A = 0;
        $B = 0;

        for ($i = 0, $c = 5; $i <= 11; $i++, $c--):
            $c = ($c == 1 ? 9 : $c);
            $A += $CNPJDIG[$i] * $c;
        endfor;

        for ($i = 0, $c = 6; $i <= 12; $i++, $c--):
            if (str_repeat($i, 14) == $CNPJDIG):
                return false;
            endif;
            $c = ($c == 1 ? 9 : $c);
            $B += $CNPJDIG[$i] * $c;
        endfor;

        $somaA = (($A % 11) < 2) ? 0 : 11 - ($A % 11);
        $somaB = (($B % 11) < 2) ? 0 : 11 - ($B % 11);

        if (strlen($CNPJDIG) != 14):
            return false;
        elseif ($somaA != $CNPJDIG[12] || $somaB != $CNPJDIG[13]):
            return false;
        else:
            return true;
        endif;
    }
    
    public function Email($Email){
        $EmailDIG = (string) $Email;
        $EmailFORMAT = '/[a-z0-9_\.\-]+@[a-z0-9_\.\-]*[a-z0-9_\.\-]+\.[a-z]{2,4}$/';
        
        if(preg_match($EmailFORMAT, $EmailDIG)):
            return true;
        else:
            return false;
        endif;
    }
    
    
    
}