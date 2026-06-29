<?php
class EPSpayment
{
    public $base_url = 'https://sandboxpgapi.eps.com.bd';
    // public $base_url = 'https://pgapi.eps.com.bd'; // For live

    public $merchentID = '';
    public $storeID = '';
    public $username = '';
    public $password = '';
    public $EPShash = '';

    private function generateHash($data)
    {
        return base64_encode(hash_hmac('sha512', $data, $this->EPShash, true));
    }


    public function getToken()
    {
        $body = [
            'userName' => $this->username,
            'password' => $this->password,
        ];

        $ch = curl_init($this->base_url . '/v1/Auth/GetToken');
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'Content-Type: application/json',
            'x-hash: ' . $this->generateHash($this->username)
        ]);

        $response = json_decode(curl_exec($ch));
        curl_close($ch);
        return $response->token;
    }
    //--------- getToken -------------


    //------------------ createPayment -------------
    public function createPayment($token, $merchantTransactionId, $amount, $callbackURL, $customerName, $customerEmail, $customerStreet, $customerCity, $customerState, $customerPostcode, $customerCountry, $customerPhone, $productName, $productProfile)
    {
        $requestbody = array(
            'merchantID' => $this->merchentID,
            'storeID' => $this->storeID,
            'CustomerOrderId' => $merchantTransactionId,
            'merchantTransactionId' => $merchantTransactionId,
            'TransactionTypeId' => 1,
            'totalAmount' => $amount,
            'successUrl' => $callbackURL,
            'failUrl' => $callbackURL,
            'cancelUrl' => $callbackURL,
            'customerName'=> $customerName,
            'customerEmail'=> $customerEmail,
            'customerAddress'=> $customerStreet,
            'customerCity'=> $customerCity,
            'customerState'=> $customerState,
            'customerPostcode' => $customerPostcode,
            'customerCountry'=> $customerCountry,
            'customerPhone'=> $customerPhone,
            'productName' => $productName,
            'productProfile'=> $productProfile
        );
        $ch = curl_init($this->base_url . '/v1/EPSEngine/InitializeEPS');
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestbody));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token,
            'x-hash: ' . $this->generateHash($merchantTransactionId)
        ]);

        $resultdata = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($resultdata, true);
        return $result;
    }
    

    public function verifyPayment($token, $merchantTransactionId)
    {
        $ch = curl_init($this->base_url . '/v1/EPSEngine/CheckMerchantTransactionStatus?merchantTransactionId='.$merchantTransactionId);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token,
            'x-hash: ' . $this->generateHash($merchantTransactionId)
        ]);

        $resultdata = curl_exec($ch);
        curl_close($ch);
        return $resultdata;
    }
    //------------------ executePayment -------------

}
?>