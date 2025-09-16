<?php
namespace App\Controllers;

class SmsController extends BaseController
{
    private $token = "ODc2NTc4NTYyNjo1UUcwVko2OUlaRDE=";
    private $authorization = "Authorization: Bearer ";
    private $fields_string = "";
    private $smstype = "0"; // 0: remitente largo, 1: remitente corto
    private $shorturl = "0"; // acortador URL
    private $api_url = 'https://api3.gamanet.pe/token/smssend';

    public function __construct()
    {
        $this->authorization .= $this->token;
    }

    /**
     * Muestra el formulario para enviar SMS
     */
    public function showForm()
    {
        return view('enviar');
    }

    /**
     * Envía un mensaje SMS
     * @param string $smstext Texto del mensaje
     * @param string $smsnumber Número de teléfono
     * @return array Response with status and message
     */
    public function sendSMS($smstext = '', $smsnumber = ''): array
    {
        try {
            if (empty($smstext) || empty($smsnumber)) {
                return [
                    'success' => false,
                    'message' => 'El mensaje y número son requeridos'
                ];
            }

            $fields = [
                'smsnumber' => urlencode($smsnumber),
                'smstext' => urlencode($smstext),
                'smstype' => urlencode($this->smstype),
                'shorturl' => urlencode($this->shorturl)
            ];

            // Prepare query string
            foreach ($fields as $key => $value) {
                $this->fields_string .= $key . '=' . $value . '&';
            }
            $this->fields_string = rtrim($this->fields_string, '&');

            // Initialize cURL
            $ch = curl_init();

            // Set cURL options
            curl_setopt_array($ch, [
                CURLOPT_URL => $this->api_url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_POST => count($fields),
                CURLOPT_POSTFIELDS => $this->fields_string,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/x-www-form-urlencoded',
                    $this->authorization
                ]
            ]);

            // Execute request
            $result = curl_exec($ch);
            
            if (curl_errno($ch)) {
                throw new \Exception('Error cURL: ' . curl_error($ch));
            }

            curl_close($ch);
            $response = json_decode($result, true);

            if (!$response) {
                throw new \Exception('Error al decodificar la respuesta');
            }

            return [
                'success' => ($response['message'] == '0'),
                'message' => $response['message'] == '0' ? 'Mensaje enviado exitosamente' : 'Error al enviar mensaje',
                'data' => $response
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Procesa la solicitud del formulario
     */
    public function processRequest()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
            $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);
            
            $result = $this->sendSMS($message, $phone);
            
            header('Content-Type: application/json');
            echo json_encode($result);
            exit;
        }
    }
}