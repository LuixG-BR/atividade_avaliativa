<?php
header("Content-Type: application/json; charset=utf-8");

$titulo = $_POST['titulo'] ?? "Evento";
$data = $_POST['data'] ?? null;
$local = $_POST['local'] ?? "etec Registro";

$resposta = [
   "status"=>"sucesso",
   "metodo"=> "POST",
   "tema"=> "Agenda de Eventos da ETEC",
   "mensagem"=> "Evento cadastrado com sucesso.",
   "evento"=> [
      "id"=> 4,
      "titulo"=> "$titulo",
      "data"=> "$data",
      "local"=> "$local"
]];

http_response_code(200);
echo json_encode($resposta, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); 