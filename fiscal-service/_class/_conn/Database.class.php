<?php

/**
 * Classe responsável pelo gerenciamento dos bancos de dados
 *
 * @author Marques Junior
 */
class Database {

    private $Host = "localhost";
    private $User = "root";
    private $Pass = "";
    private $Dbsa = "_curso_integraphp_nfe";
    private $MyConn = "";
    
    //FAZ A CONEXÃO COM O BANCO DE DADOS
    private function Conn(){
        $this->MyConn = mysqli_connect($this->Host, $this->User, $this->Pass, $this->Dbsa, '3306');
        return $this->MyConn;
    }
    
    //FAZ O CADASTRO
    public function Create($Tabela, array $Dados){
        $Campos = implode(',', array_keys($Dados));
        $Fields = "'" . implode("','", array_values($Dados)) . "'";
        $SqlCreate = "INSERT INTO {$Tabela} ({$Campos}) VALUES({$Fields})";
        $QuerySqlCreate = mysqli_query($this->Conn(), $SqlCreate);
        if ($QuerySqlCreate) :
            return true;
        else:
            echo mysqli_error($this->Conn());
        endif;
    }
    
    //FAZ LEITURA
    public function Read($Tabela, $Condicao = NULL){
        $SqlRead = "SELECT * FROM {$Tabela} {$Condicao}";
        $QueryRead = mysqli_query($this->Conn(), $SqlRead);
        if($QueryRead):
            return $QueryRead;
        else:
            echo mysqli_error($this->Conn());
        endif;
    }
    
    //FAZ LEITURA COM INNER JOIN
    public function ReadComposta($Query){
        $QueryRead = mysqli_query($this->Conn(), $Query);
        if($QueryRead):
            return $QueryRead;
        else:
            echo mysqli_error($this->Conn());
        endif;
    }
    
    //FAZ EDIÇÃO
    public function Update($Tabela, array $Dados, $Condicao = NULL){
        foreach ($Dados as $Keys => $ValuesKeys) {
            $CamposFields[] = "$Keys = '$ValuesKeys'";
        }
        
        $CamposFields = implode(", ", $CamposFields);
        $SqlUpdate = "UPDATE {$Tabela} SET {$CamposFields} {$Condicao}";
        $QueryUpdate = mysqli_query($this->Conn(), $SqlUpdate);
        
        if($QueryUpdate):
            return true;
        else:
            echo mysqli_error($this->Conn());
        endif;
    }
    
    //FAZ DELETE
    public function Delete($Tabela, $Condicao = NULL){
        $SqlDelete = "DELETE FROM {$Tabela} {$Condicao}";
        $QueryDelete = mysqli_query($this->Conn(), $SqlDelete);
        
        if($QueryDelete):
            return true;
        else:
            echo mysqli_error($this->Conn());
        endif;
    }
    
    //BUSCA QUANTIDADE DE LINHAS
    public function NumQuery($Query){
        $CountQuery = mysqli_num_rows($Query);
        return $CountQuery;
    }
    
}
