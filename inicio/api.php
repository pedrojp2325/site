<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obter o CPF enviado pelo AJAX
    $cpf = $_POST['cpf'];

    // Validar CPF
    if (empty($cpf)) {
       
        echo json_encode(['success' => false, 'message' => 'CPF não informado.']);
        exit;
    }

   

    // URL da API
    $url = "https://mk7projectts.com.br/api/?token=552245&cpf={$cpf}";
  

    // Configurar o cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    // Executar a requisição
    $response = curl_exec($ch);
  

    // Verificar erros
    if (curl_errno($ch)) {
        $error = curl_error($ch);
        logConsulta("Erro na API: " . $error);
        echo json_encode(['success' => false, 'message' => 'Erro ao conectar à API.']);
        curl_close($ch);
        exit;
    }

    // Fechar o cURL
    curl_close($ch);

    // Decodificar o JSON retornado pela API
    $data = json_decode($response, true);

    // Verificar se a API retornou dados
    if (isset($data)) {
       
        echo json_encode(['success' => true, 'data' => $data]);
    } else {
     
        echo json_encode(['success' => false, 'message' => 'Nenhum dado encontrado.']);
    }
}
?>