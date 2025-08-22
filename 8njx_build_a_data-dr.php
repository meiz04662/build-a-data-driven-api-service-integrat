<?php
/*
 * 8njx_build_a_data-dr.php
 * A data-driven API service integrator
 */

class DataDrivenAPIServiceIntegrator {
    private $config;
    private $apiServices;

    public function __construct($config) {
        $this->config = $config;
        $this->apiServices = array();
    }

    public function addAPIService($serviceName, $apiEndpoint, $apiKey) {
        $this->apiServices[$serviceName] = array(
            'endpoint' => $apiEndpoint,
            'key' => $apiKey
        );
    }

    public function integrateData($serviceName, $requestData) {
        if (array_key_exists($serviceName, $this->apiServices)) {
            $apiService = $this->apiServices[$serviceName];
            $response = $this->makeAPIRequest($apiService['endpoint'], $requestData, $apiService['key']);
            return $response;
        } else {
            throw new Exception("API Service not found");
        }
    }

    private function makeAPIRequest($endpoint, $requestData, $apiKey) {
        // Implement API request logic here
        // For demonstration purposes, return a sample response
        return array(
            'status' => 'success',
            'data' => $requestData
        );
    }
}

// Sample configuration
$config = array(
    'api_services' => array(
        'service1' => array(
            'endpoint' => 'https://api.service1.com/data',
            'key' => 'api_key_1'
        ),
        'service2' => array(
            'endpoint' => 'https://api.service2.com/data',
            'key' => 'api_key_2'
        )
    )
);

// Initialize the integrator
$integrator = new DataDrivenAPIServiceIntegrator($config);

// Add API services
$integrator->addAPIService('service1', 'https://api.service1.com/data', 'api_key_1');
$integrator->addAPIService('service2', 'https://api.service2.com/data', 'api_key_2');

// Integrate data
$response = $integrator->integrateData('service1', array('param1' => 'value1', 'param2' => 'value2'));
var_dump($response);

?>