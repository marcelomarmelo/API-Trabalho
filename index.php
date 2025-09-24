<?php 
header("Content-Type: application/json; charset=utf-8"); // utilizado para que a resposta da aplicação seja em json
header("Acess-Control-Allow-Origin: *"); //permite as origens do frontend e do dominio que ele utilizar
header("Acess-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS"); //metodos permitidos

$host = "localhost";
$user = "root";
$password = "";
$banco = "";

$conn = new mysqli($host,$user,$password,$banco);

if($$conn->connect_error)
{
    http_response_code(500);
    echo json_encode(["error" => "falha na conexão: " . $conn->connect_error]);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
//direcionar o código para o método correto
switch($method) 
{
    case 'GET':
// if para testar a variavel e se nao existir a query busca os registros
        if(isset($_GET['pesquisa'])) {
            //as porcentagens simbolizam que a palavra pode estar em qualquer lugar do texto
            $pesquisa = "%" . $_GET['pesquisa'] . "%";
            //prepara o sql
            $stmt = $conn->prepare("SELECT * from wwwww where WWWW LIKE ? or WWWW LIKE ?");
            //substitui os parametros para evitar sql injection(ameaça de segurança em bases de dados)
            $stmt->bind_param("ss", $pesquisa, $pesquisa);
            //executar a query
            $stmt->execute();
            //salvar o retorno da pesquisa no banco e insere na variavel resultado
            $resultado = $stmt->get_result();
        }
        else {
            //busca uma lista de wwwww a partir do id da primary key
            $resultado = $conn->query("SELECT * FROM wwwwwww ORDER BY ID DESC");

        }

        //array que volta para a tela
        $retorno = [];

        //loop para transformar o resultado do sql para uma array associativa(estrutura em que os valores são obtidos atraves de chaves que são definidas pelo programador)
        //adiciona cada linha no final do retorno da array 
        while($linha = $resultado->fetch_assoc()) {

            $retorno[] = $linha;

        }

        //imprime na tela todo o conteudo obtido do banco
        echo json_encode($retorno);
        break;
        
    //metodo post irá incluir os registros na base de dados
    case 'POST':
        //linha le o conteudo no body da requisição e transforma em json
        $data = json_decode(file_get_contentes("php://input"), true);
        //comando sql
        $stmt = $conn->prepare("INSERT INTO wwwwww (wwww,wwww,wwww,www,ww) VALUES(?,?,?,?)");
        //parametros trocados pelos dados, para proteger contra sql injection(ja explicado)
        $stmt->bind_param("ssssi",$data['wwww'],$data['wwww'],$data);
        //executar o comando sql
        $stmt->execute();

        //retorna para o usuario o status ok e o id inserido
        echo json_encode(["status"=> "ok","insert_id" => $stmt->insert_id]);
        break;

        //metodo put que serve para editar um registro na base de dados 
    case 'PUT':
        //linha que le todo o conteudo do body da requisição e transforma em json
        $data = json_decode(file_get_contents("php://input"), true);
        //fazendo o comando sql
        $stmt = $conn->prepare("UPDATE wwwwww SET wwwww=?,wwww=?, where ID=?");
        //parametros trocadas para evitar sql injection
        $stmt->bind_param("ssssii",$data['www']);
        //execução do comando
        $stmt->execute();
        //retorna o status ok
        echo json_encode(["status"=> "ok"]);
        break;

        //metodo delete exclui registros na base de dados
    case 'DELETE':
        //recebe o id que vem com a url
        $id = $_GET['id'];
        //faz o comando sql
        $stmt = conn->prepare("DELETE FROM wwwwww WHERE id=?");
        //substitui parametros
        $stmt->bind_param("i",$id);
        //executa o comando sql
        $stmt->execute();
        //retorna o status ok para o frontend
        echo json_encode(["status"=> "ok"]);
        break;




}