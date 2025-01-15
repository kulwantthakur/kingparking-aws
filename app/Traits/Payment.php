<?php

namespace App\Traits;

use App\Models\User;
use Log;
use net\authorize\api\contract\v1 as AnetAPI;
use net\authorize\api\controller as AnetController;

trait Payment
{
    public function merchantAuth()
    {
        if (app()->environment() === 'local') {
            $login_id = env('AUTHORIZE_PAYMENT_API_LOGIN_ID_SANDBOX');
            $trans_key = env('AUTHORIZE_PAYMENT_TRANSACTION_KEY_SANDBOX');
        } else {
            $login_id = env('AUTHORIZE_PAYMENT_API_LOGIN_ID');
            $trans_key = env('AUTHORIZE_PAYMENT_TRANSACTION_KEY');
        }

        $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
        $merchantAuthentication->setName($login_id);
        $merchantAuthentication->setTransactionKey($trans_key);

        return $merchantAuthentication;
    }

    public function getEnv()
    {
        if (app()->environment() === 'local') {
            return \net\authorize\api\constants\ANetEnvironment::SANDBOX;
        } else {
            return \net\authorize\api\constants\ANetEnvironment::PRODUCTION;
        }
    }

    public function authorizeChargeCard($card_number, $card_expiry_month, $card_expiry_year, $amount)
    {
        $refId = 'ref'.time();
        // Create the payment data for a credit card
        $creditCard = new AnetAPI\CreditCardType();
        $creditCard->setCardNumber($card_number);
        //$creditCard->setExpirationDate("2023-12");
        $expiry = $card_expiry_month.'-'.$card_expiry_year;
        $creditCard->setExpirationDate($expiry);

        $paymentOne = new AnetAPI\PaymentType();
        $paymentOne->setCreditCard($creditCard);
        // Create a transaction
        $transactionRequestType = new AnetAPI\TransactionRequestType();
        $transactionRequestType->setTransactionType('authCaptureTransaction');
        $transactionRequestType->setAmount($amount);

        $transactionRequestType->setPayment($paymentOne);
        $request = new AnetAPI\CreateTransactionRequest();
        $request->setMerchantAuthentication($this->merchantAuth());
        $request->setRefId($refId);
        $request->setTransactionRequest($transactionRequestType);
        $controller = new AnetController\CreateTransactionController($request);
        $response = $controller->executeWithApiResponse($this->getEnv());

        return $response;
    }

    //get transaction detail
    public function authorizeTransactionByID($transactionId)
    {
        $refId = 'ref'.time();
        $request = new AnetAPI\GetTransactionDetailsRequest();
        $request->setMerchantAuthentication($this->merchantAuth());
        $request->setTransId($transactionId);
        $controller = new AnetController\GetTransactionDetailsController($request);
        $response = $controller->executeWithApiResponse($this->getEnv());

        return $response;
    }

    //refund
    public function authorizeRefundTransaction($refTransId, $amount, $card, $expiry)
    {
        Log::info('Authorize customer refund init');
        $refId = 'ref'.time();

        // Set up credit card details
        $creditCard = new AnetAPI\CreditCardType();
        $creditCard->setCardNumber($card);
        $creditCard->setExpirationDate($expiry);

        $paymentOne = new AnetAPI\PaymentType();
        $paymentOne->setCreditCard($creditCard);

        // Create an order object and set the description to "Refund"
        $order = new AnetAPI\OrderType();
        $order->setDescription('Refund');

        // Create a transaction request
        $transactionRequest = new AnetAPI\TransactionRequestType();
        $transactionRequest->setTransactionType('refundTransaction');
        $transactionRequest->setAmount($amount);
        $transactionRequest->setPayment($paymentOne);
        $transactionRequest->setRefTransId($refTransId);
        $transactionRequest->setOrder($order); // Add the order with description

        $request = new AnetAPI\CreateTransactionRequest();
        $request->setMerchantAuthentication($this->merchantAuth());
        $request->setRefId($refId);
        $request->setTransactionRequest($transactionRequest);

        $controller = new AnetController\CreateTransactionController($request);
        $response = $controller->executeWithApiResponse($this->getEnv());

        Log::info('Authorize customer refund complete of Amount: '.$amount.'');

        return $response;
    }

    //void
    public function authorizeVoidTransaction($transactionId)
    {
        Log::info('Authorize customer void transaction init');
    
        // Create an order object and set the description to "voided"
        $order = new AnetAPI\OrderType();
        $order->setDescription('Void');
    
        // Create a transaction request for a void
        $transactionRequest = new AnetAPI\TransactionRequestType();
        $transactionRequest->setTransactionType('voidTransaction');
        $transactionRequest->setRefTransId($transactionId);
        $transactionRequest->setOrder($order); // Add the order with description
    
        $request = new AnetAPI\CreateTransactionRequest();
        $request->setMerchantAuthentication($this->merchantAuth());
        $refId = 'ref'.time();
        $request->setRefId($refId);
        $request->setTransactionRequest($transactionRequest);
    
        $controller = new AnetController\CreateTransactionController($request);
        $response = $controller->executeWithApiResponse($this->getEnv());
    
        Log::info('Authorize customer void complete');
    
        return $response;
    }    

    public function authorizeCreateCustomerProfile(User $user, $card, $expiry, $cvc)
    {
        //Log::info('Authorize customer create init ID:'.$user->id);
        $refId = 'ref'.time();
        // Set credit card information for payment profile
        $creditCard = new AnetAPI\CreditCardType();
        $creditCard->setCardNumber($card);
        $creditCard->setExpirationDate($expiry);
        $creditCard->setCardCode($cvc);
        $paymentCreditCard = new AnetAPI\PaymentType();
        $paymentCreditCard->setCreditCard($creditCard);

        // Create the Bill To info for new payment type
        $billTo = new AnetAPI\CustomerAddressType();
        $billTo->setFirstName($user->first_name);
        $billTo->setLastName($user->last_name);
        //$billTo->setCompany("Souveniropolis");
        $billTo->setAddress($user->address);
        $billTo->setCity($user->city);
        $billTo->setState($user->state);
        $billTo->setZip($user->zip_code);
        $billTo->setCountry($user->country);
        $billTo->setPhoneNumber($user->phone);
        //$billTo->setfaxNumber("999-999-9999");

        // Create a new CustomerPaymentProfile object
        $paymentProfile = new AnetAPI\CustomerPaymentProfileType();
        $paymentProfile->setCustomerType('individual');
        $paymentProfile->setBillTo($billTo);
        $paymentProfile->setPayment($paymentCreditCard);
        $paymentProfiles[] = $paymentProfile;
        // Create a new CustomerProfileType and add the payment profile object
        $customerProfile = new AnetAPI\CustomerProfileType();
        //$customerProfile->setDescription();
        $customerProfile->setMerchantCustomerId($user->id);
        $customerProfile->setEmail($user->email);
        $customerProfile->setpaymentProfiles($paymentProfiles);

        // Assemble the complete transaction request
        $request = new AnetAPI\CreateCustomerProfileRequest();
        $request->setMerchantAuthentication($this->merchantAuth());
        $request->setRefId($refId);
        $request->setProfile($customerProfile);
        // Create the controller and get the response
        $controller = new AnetController\CreateCustomerProfileController($request);
        $response = $controller->executeWithApiResponse($this->getEnv());

        return $response;
    }

    public function authorizeUpdateCustomerProfile(User $user, $card, $expiry, $cvc)
    {
        //Log::info('Authorize customer update init ID:'.$user->id);
        $customerProfileId = $user->customer_profile_id;
        $customerPaymentProfileId = $user->payment_profile_id;
        // Set the transaction's refId
        $refId = 'ref'.time();
        $request = new AnetAPI\GetCustomerPaymentProfileRequest();
        $request->setMerchantAuthentication($this->merchantAuth());
        $request->setRefId($refId);
        $request->setCustomerProfileId($customerProfileId);
        $request->setCustomerPaymentProfileId($customerPaymentProfileId);

        $controller = new AnetController\GetCustomerPaymentProfileController($request);
        $response = $controller->executeWithApiResponse($this->getEnv());
        if (($response != null) && ($response->getMessages()->getResultCode() == 'Ok')) {
            $billto = new AnetAPI\CustomerAddressType();
            $billto = $response->getPaymentProfile()->getbillTo();

            $creditCard = new AnetAPI\CreditCardType();
            $creditCard->setCardNumber($card);
            $creditCard->setExpirationDate($expiry);
            $creditCard->setCardCode($cvc);

            $paymentCreditCard = new AnetAPI\PaymentType();
            $paymentCreditCard->setCreditCard($creditCard);
            $paymentprofile = new AnetAPI\CustomerPaymentProfileExType();
            $paymentprofile->setBillTo($billto);
            $paymentprofile->setCustomerPaymentProfileId($customerPaymentProfileId);
            $paymentprofile->setPayment($paymentCreditCard);

            // Update the Bill To info for new payment type
            $billto->setFirstName($user->first_name);
            $billto->setLastName($user->last_name);
            $billto->setAddress($user->address);
            $billto->setCity($user->city);
            $billto->setState($user->state);
            $billto->setZip($user->zip_code);
            $billto->setPhoneNumber($user->phone);
            //$billto->setfaxNumber("999-999-9999");
            $billto->setCountry($user->country);

            // Update the Customer Payment Profile object
            $paymentprofile->setBillTo($billto);

            // Submit a UpdatePaymentProfileRequest
            $request = new AnetAPI\UpdateCustomerPaymentProfileRequest();
            $request->setMerchantAuthentication($this->merchantAuth());
            $request->setCustomerProfileId($customerProfileId);
            $request->setPaymentProfile($paymentprofile);

            $controller = new AnetController\UpdateCustomerPaymentProfileController($request);
            $response = $controller->executeWithApiResponse($this->getEnv());

            return $response;
        } else {
            Log::info('Authorize update customer profile failed and request redirected to Create method ID:'.$user->id);
            $this->authorizeCreateCustomerProfile($user, $card, $expiry, $cvc);
        }

        return $response;
    }

    public function authorizeChargeCustomerProfile($profileid, $paymentprofileid, $amount, $invoiceId)
    {
        $refId = 'ref'.time();
        $profileToCharge = new AnetAPI\CustomerProfilePaymentType();
        $profileToCharge->setCustomerProfileId($profileid);
        $paymentProfile = new AnetAPI\PaymentProfileType();
        $paymentProfile->setPaymentProfileId($paymentprofileid);
        $profileToCharge->setPaymentProfile($paymentProfile);

        // Create order information
        $order = new AnetAPI\OrderType();
        $order->setInvoiceNumber($invoiceId);
        $order->setDescription('Parking Reservation');

        $transactionRequestType = new AnetAPI\TransactionRequestType();
        $transactionRequestType->setTransactionType('authCaptureTransaction');
        $transactionRequestType->setAmount($amount);
        $transactionRequestType->setOrder($order);
        $transactionRequestType->setProfile($profileToCharge);
        $transactionRequestType->setCustomerIP(request()->ip());

        $request = new AnetAPI\CreateTransactionRequest();
        $request->setMerchantAuthentication($this->merchantAuth());
        $request->setRefId($refId);
        $request->setTransactionRequest($transactionRequestType);
        $controller = new AnetController\CreateTransactionController($request);
        $response = $controller->executeWithApiResponse($this->getEnv());

        return $response;
    }
}
