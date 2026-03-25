<?php
$titulo = $_POST["titulo"] ?? "Sem titulo definido";
$data = $_POST["data"] ?? "Sem data definida";
$local = $_POST["local"] ?? "Sem locall definido";

echo "status: sucesso";
echo "metodo: POST";
echo "tema: Agenda de Eventos da ETEC";
echo "mensagem: Evento cadastrado com sucesso.";

echo "Titulo do evento: " . $titulo;
echo "Data do evento:" . $data;
echo "Local do evento:" . $local;