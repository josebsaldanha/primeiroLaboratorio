<?php
function salvarimagem(
    string $origemimagem,
    string $destinoimagens
): void {

    move_uploaded_file($origemimagem, $destinoimagens);
}


function salvarcontacto (
String $nome,
String $apelido,
String $email,
String $telefone,
String $cargo,
String $empresa,
String $categoria,
String $cidade,
string $origemimagem
): void {

$id = random_int(999, 999999);

$nomeimagem = "$id.jpg";

 $caminhoficheiro = "data/contactos.csv";

    $conteudo = "$id;$nome;$apelido;$email;$telefone;$cargo;$empresa;$categoria;$cidade;$nomeimagem" . PHP_EOL;

    file_put_contents($caminhoficheiro, $conteudo, FILE_APPEND);

    $destinoimagens ="uploads/$nomeimagem";

    salvarimagem($origemimagem, $destinoimagens);
}
// Listar os dados 
function listarContactos(): array {
    $caminhoficheiro = "data/contactos.csv";
    $conteudo = file_get_contents($caminhoficheiro);

    $contactos = explode("\n", $conteudo);

    $arrayContactos = [];

    foreach ($contactos as $contacto){
        if ($contacto !== "") {
            $arrayContactos[] = explode(";", $contacto);
        }
    
    }

        // Transformar em array associativo
    $arrayContactosAssociativo = [];

    foreach ($arrayContactos as $contacto){
        $arrayContactosAssociativo[] = [
            "id" => $contacto[0],
            "nome" => $contacto[1],
            "apelido" => $contacto[2],
            "email" => $contacto[3],
            "telefone" => $contacto[4],
            "cargo" => $contacto[5],
            "empresa" => $contacto[6],
            "categoria" => $contacto[7],
            "cidade" => $contacto[8],
            "foto" => $contacto[9],
            ];
        }
    return $arrayContactosAssociativo;
}
// Fazer pesquisa
function pesquisarContactos(string $valor): array {
// 1. Buscar todos

$RegistosExistentes = listarContactos();
// 2. Filtrar por telefone,email,nome
$registosFiltrados = [];
foreach ($RegistosExistentes as $registo) {
    if ($registo["nome"] == $valor || $registo["telefone"] == $valor || $registo["email"] == $valor) {
        $registosFiltrados[] = $registo;
    }
}


return $registosFiltrados;
}

?>