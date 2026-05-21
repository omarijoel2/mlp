<?php

namespace App\Http\Controllers;

use App\Jobs\SendEmail;
use App\Models\Phone_number;
use App\Models\Shortcode;
use App\Models\Transaction;
use App\Models\Service;
use App\Traits\Access;
use Illuminate\Support\Facades\Log;

class Callbacks
    {
        use Access;
        public function processB2BRequestCallback()
            {
                $callbackJSONData 						=	file_get_contents('php://input');
                $callbackData 							=	json_decode($callbackJSONData)->Result;
                $resultCode 							=	$callbackData->ResultCode;
                $resultDesc 							=	$callbackData->ResultDesc;
                $originatorConversationID 				=	$callbackData->OriginatorConversationID;
                $conversationID 						=	$callbackData->ConversationID;
                $transactionID 							=	$callbackData->TransactionID;
                $transactionReceipt						=	$callbackData->ResultParameters->ResultParameter[0]->Value;
                $transactionAmount						=	$callbackData->ResultParameters->ResultParameter[1]->Value;
                $b2CWorkingAccountAvailableFunds		=	$callbackData->ResultParameters->ResultParameter[2]->Value;
                $b2CUtilityAccountAvailableFunds		=	$callbackData->ResultParameters->ResultParameter[3]->Value;
                $transactionCompletedDateTime			=	$callbackData->ResultParameters->ResultParameter[4]->Value;
                $receiverPartyPublicName				=	$callbackData->ResultParameters->ResultParameter[5]->Value;
                $B2CChargesPaidAccountAvailableFunds	=	$callbackData->ResultParameters->ResultParameter[6]->Value;
                $B2CRecipientIsRegisteredCustomer		=	$callbackData->ResultParameters->ResultParameter[7]->Value;

                $result=array(
                    "resultCode"							=>	$resultCode,
                    "resultDesc"							=>	$resultDesc,
                    "originatorConversationID"				=>	$originatorConversationID,
                    "conversationID"						=>	$conversationID,
                    "transactionID"							=>	$transactionID,
                    "transactionReceipt"					=>	$transactionReceipt,
                    "transactionAmount"						=>	$transactionAmount,
                    "b2CWorkingAccountAvailableFunds"		=>	$b2CWorkingAccountAvailableFunds,
                    "b2CUtilityAccountAvailableFunds"		=>	$b2CUtilityAccountAvailableFunds,
                    "transactionCompletedDateTime"			=>	$transactionCompletedDateTime,
                    "receiverPartyPublicName"				=>	$receiverPartyPublicName,
                    "B2CChargesPaidAccountAvailableFunds"	=>	$B2CChargesPaidAccountAvailableFunds,
                    "B2CRecipientIsRegisteredCustomer"		=>	$B2CRecipientIsRegisteredCustomer
                );


            }

        public function processB2CRequestCallback()
            {
                $callbackJSONData	 				=	file_get_contents('php://input');
                $callbackData 						= 	json_decode($callbackJSONData);
                $resultCode 						=  	$callbackData->Result->ResultCode;
                $resultDesc 						=	$callbackData->Result->ResultDesc;
                $originatorConversationID 			= 	$callbackData->Result->OriginatorConversationID;
                $conversationID 					=	$callbackData->Result->ConversationID;
                $transactionID 						=	$callbackData->Result->TransactionID;
                $initiatorAccountCurrentBalance 	= 	$callbackData->Result->ResultParameters->ResultParameter[0]->Value;
                $debitAccountCurrentBalance 		=	$callbackData->Result->ResultParameters->ResultParameter[1]->Value;
                $amount 							=	$callbackData->Result->ResultParameters->ResultParameter[2]->Value;
                $debitPartyAffectedAccountBalance	=	$callbackData->Result->ResultParameters->ResultParameter[3]->Value;
                $transCompletedTime 				=	$callbackData->Result->ResultParameters->ResultParameter[4]->Value;
                $debitPartyCharges 					= 	$callbackData->Result->ResultParameters->ResultParameter[5]->Value;
                $receiverPartyPublicName 			= 	$callbackData->Result->ResultParameters->ResultParameter[6]->Value;
                $currency							=	$callbackData->Result->ResultParameters->ResultParameter[7]->Value;

                $result=array(
                    "resultCode"						=>	$resultCode,
                    "resultDesc"						=>	$resultDesc,
                    "originatorConversationID"			=>	$originatorConversationID,
                    "conversationID"					=>	$conversationID,
                    "transactionID"						=>	$transactionID,
                    "initiatorAccountCurrentBalance"	=>	$initiatorAccountCurrentBalance,
                    "debitAccountCurrentBalance"		=>	$debitAccountCurrentBalance,
                    "amount"							=>	$amount,
                    "debitPartyAffectedAccountBalance"	=>	$debitPartyAffectedAccountBalance,
                    "transCompletedTime"				=>	$transCompletedTime,
                    "debitPartyCharges"					=>	$debitPartyCharges,
                    "receiverPartyPublicName"			=>	$receiverPartyPublicName,
                    "currency"							=>	$currency
                );



            }

        public function C2BRequestValidation()
            {

                $callbackJSONData 	=	file_get_contents('php://input');
                $callbackData 		=	json_decode($callbackJSONData);
                //Log::error('Validation: '.$callbackJSONData);
                $transactionType 	=	$callbackData->TransactionType;
                $transID 			=	$callbackData->TransID;
                $transTime 			=	$callbackData->TransTime;
                $transAmount 		=	$callbackData->TransAmount;
                $businessShortCode 	=	$callbackData->BusinessShortCode;
                $billRefNumber 		=	$callbackData->BillRefNumber;
                $invoiceNumber 		=	$callbackData->InvoiceNumber;
                $orgAccountBalance 	= 	$callbackData->OrgAccountBalance;
                $thirdPartyTransID 	=	$callbackData->ThirdPartyTransID;
                $MSISDN 			=	$callbackData->MSISDN;
                $firstName 			=	$callbackData->FirstName;
                $middleName 		=	$callbackData->MiddleName??'';
                $lastName 			=	$callbackData->LastName??'';

                $result =   array(
                                    "transTime"			=>	$transTime,
                                    "transAmount"		=>	$transAmount,
                                    "businessShortCode"	=>	$businessShortCode,
                                    "billRefNumber"		=>	$billRefNumber,
                                    "invoiceNumber"		=>	$invoiceNumber,
                                    "orgAccountBalance"	=>	$orgAccountBalance,
                                    "thirdPartyTransID"	=>	$thirdPartyTransID,
                                    "MSISDN"			=>	$MSISDN,
                                    "firstName"			=>	$firstName,
                                    "lastName"			=>	$lastName??'',
                                    "middleName"		=>	$middleName??'',
                                    "transID"			=>	$transID,
                                    "transactionType"	=>	$transactionType
                                );

                $callback = Service::where('prefix',Access::getprefix($result["billRefNumber"]) )
                                    ->where('shortcode',$result["businessShortCode"])
                                    ->first()
                                    ->validation_url;
                if($callback != TRUE)
                    {
                        return array("ResultCode"=>0,"ResultDesc"=>"Accepted");
                    }
                else
                    {
                        $check = $this->curl_post($callback,['transcode'=>$result["billRefNumber"],"amount"=>$result["orgAccountBalance"]]);
                        if($check->status)
                            {
                                return array("ResultCode"=>0,"ResultDesc"=>"Accepted");
                            }
                        else
                            {
                                return	array("ResultCode"=>'C2B00012',"ResultDesc"=>$check->message);
                            }
                    }


            }

        public function processC2BRequestConfirmation()
            {
                $callbackJSONData 	=	file_get_contents('php://input');
                $callbackData 		=	json_decode($callbackJSONData);
                $transactionType 	=	$callbackData->TransactionType;
                $transID 			= 	$callbackData->TransID;
                $transTime 			=	$callbackData->TransTime;
                $transAmount 		=	$callbackData->TransAmount;
                $businessShortCode 	=	$callbackData->BusinessShortCode;
                $billRefNumber 		=	$callbackData->BillRefNumber;
                $invoiceNumber 		=	$callbackData->InvoiceNumber;
                $orgAccountBalance 	=	$callbackData->OrgAccountBalance;
                $thirdPartyTransID 	=	$callbackData->ThirdPartyTransID;
                $MSISDN 			=	$callbackData->MSISDN;
                $firstName 			=	$callbackData->FirstName;
                $middleName 		= 	$callbackData->MiddleName??'';
                $lastName 			=	$callbackData->LastName??'';


                $result             =array(

                                                "transTime"			=>	$transTime,
                                                "transAmount"		=>	$transAmount,
                                                "businessShortCode"	=>	$businessShortCode,
                                                "billRefNumber"		=>	$billRefNumber,
                                                "invoiceNumber"		=>	$invoiceNumber,
                                                "orgAccountBalance"	=>	$orgAccountBalance,
                                                "thirdPartyTransID"	=>	$thirdPartyTransID,
                                                "MSISDN"			=>	$MSISDN,
                                                "firstName"			=>	$firstName,
                                                "lastName"			=>	$lastName??'',
                                                "middleName"		=>	$middleName??'',
                                                "transID"			=>	$transID,
                                                "transactionType"	=>	$transactionType
                                        );
                $this->notification([
                                        "transid"       =>  $transID,
                                        'msisdn'        =>  $MSISDN,
                                        'ref'           =>  $transID,
                                        'amount'        =>  $transAmount,
                                        'account'       =>  $billRefNumber,
                                        'customer_name' =>  ucwords($firstName.' '.$middleName.' '.$lastName),
                                        'shortcode'     =>  $businessShortCode,
                                        'trans_type'    =>  $transactionType,
                                        'trans_time'    =>  date('Y-m-d H:i:s',strtotime($transTime)),
                                        'firstname'     =>  $firstName,
                                        "middlename"    =>  $middleName,
                                        "lastname"      =>  $lastName
                                    ]);
            }

        public function processAccountBalanceRequestCallback()
            {
                $callbackJSONData=file_get_contents('php://input');
                $callbackData=json_decode($callbackJSONData);
                $resultType=$callbackData->Result->ResultType;
                $resultCode=$callbackData->Result->ResultCode;
                $resultDesc=$callbackData->Result->ResultDesc;
                $originatorConversationID=$callbackData->Result->OriginatorConversationID;
                $conversationID=$callbackData->Result->ConversationID;
                $transactionID=$callbackData->Result->TransactionID;
                $accountBalance=$callbackData->Result->ResultParameters->ResultParameter[0]->Value;
                $BOCompletedTime=$callbackData->Result->ResultParameters->ResultParameter[1]->Value;

                $result=array(
                    "resultDesc"                  =>$resultDesc,
                    "resultCode"                  =>$resultCode,
                    "originatorConversationID"    =>$originatorConversationID,
                    "conversationID"              =>$conversationID,
                    "transactionID"               =>$transactionID,
                    "accountBalance"              =>$accountBalance,
                    "BOCompletedTime"             =>$BOCompletedTime,
                    "resultType"                  =>$resultType
                );
            }

        public function processReversalRequestCallBack()
            {

                $callbackJSONData=file_get_contents('php://input');

                $callbackData = json_decode($callbackJSONData);
                $resultType=$callbackData->Result->ResultType;
                $resultCode=$callbackData->Result->ResultCode;
                $resultDesc=$callbackData->Result->ResultDesc;
                $originatorConversationID=$callbackData->Result->OriginatorConversationID;
                $conversationID=$callbackData->Result->ConversationID;
                $transactionID=$callbackData->Result->TransactionID;

                $result=array(
                    "resultType"                  =>$resultType,
                    "resultCode"                  =>$resultCode,
                    "resultDesc"                  =>$resultDesc,
                    "conversationID"              =>$conversationID,
                    "transactionID"               =>$transactionID,
                    "originatorConversationID"    =>$originatorConversationID
                );


            }

        public function processSTKPushRequestCallback()
            {
                $callbackJSONData   =   file_get_contents('php://input');
                $callbackData       =   json_decode($callbackJSONData)->Body;
                $resultCode         =   $callbackData->stkCallback->ResultCode;
                $resultDesc         =   $callbackData->stkCallback->ResultDesc;
                $merchantRequestID  =   $callbackData->stkCallback->MerchantRequestID;
                $checkoutRequestID  =   $callbackData->stkCallback->CheckoutRequestID;
                $amount             =   $callbackData->stkCallback->CallbackMetadata->Item[0]->Value;
                $mpesaReceiptNumber =   $callbackData->stkCallback->CallbackMetadata->Item[1]->Value;
                $balance            =   $callbackData->stkCallback->CallbackMetadata->Item[2]->Value;
                $transactionDate    =   $callbackData->stkCallback->CallbackMetadata->Item[3]->Value;
                $phoneNumber        =   $callbackData->stkCallback->CallbackMetadata->Item[4]->Value;

                $result = array(
                                    "resultDesc"            =>  $resultDesc,
                                    "resultCode"            =>  $resultCode,
                                    "merchantRequestID"     =>  $merchantRequestID,
                                    "checkoutRequestID"     =>  $checkoutRequestID,
                                    "amount"                =>  $amount,
                                    "mpesaReceiptNumber"    =>  $mpesaReceiptNumber,
                                    "balance"               =>  $balance,
                                    "transactionDate"       =>  $transactionDate,
                                    "phoneNumber"           =>  $phoneNumber
                                );


            }

        public function processSTKPushQueryRequestCallback()
            {
                $callbackJSONData 		=	file_get_contents('php://input');
                $callbackData 			=	json_decode($callbackJSONData);
                $responseCode 			=	$callbackData->ResponseCode;
                $responseDescription 	=	$callbackData->ResponseDescription;
                $merchantRequestID 		=	$callbackData->MerchantRequestID;
                $checkoutRequestID 		=	$callbackData->CheckoutRequestID;
                $resultCode 			=	$callbackData->ResultCode;
                $resultDesc 			=	$callbackData->ResultDesc;

                $result=array(
                                "resultCode" 			=>	$resultCode,
                                "responseDescription" 	=>	$responseDescription,
                                "responseCode" 			=>	$responseCode,
                                "merchantRequestID" 	=>	$merchantRequestID,
                                "checkoutRequestID" 	=> 	$checkoutRequestID,
                                "resultDesc" 			=>	$resultDesc
                            );


            }

        public function processTransactionStatusRequestCallback()
            {
                $callbackJSONData           =   file_get_contents('php://input');
                $callbackData               =   json_decode($callbackJSONData);
                $resultCode                 =   $callbackData->Result->ResultCode;
                $resultDesc                 =   $callbackData->Result->ResultDesc;
                $originatorConversationID   =   $callbackData->Result->OriginatorConversationID;
                $conversationID             =   $callbackData->Result->ConversationID;
                $transactionID              =   $callbackData->Result->TransactionID;
                $ReceiptNo                  =   $callbackData->Result->ResultParameters->ResultParameter[0]->Value;
                $ConversationID             =   $callbackData->Result->ResultParameters->ResultParameter[1]->Value;
                $FinalisedTime              =   $callbackData->Result->ResultParameters->ResultParameter[2]->Value;
                $Amount                     =   $callbackData->Result->ResultParameters->ResultParameter[3]->Value;
                $TransactionStatus          =   $callbackData->Result->ResultParameters->ResultParameter[4]->Value;
                $ReasonType                 =   $callbackData->Result->ResultParameters->ResultParameter[5]->Value;
                $TransactionReason          =   $callbackData->Result->ResultParameters->ResultParameter[6]->Value;
                $DebitPartyCharges          =   $callbackData->Result->ResultParameters->ResultParameter[7]->Value;
                $DebitAccountType           =   $callbackData->Result->ResultParameters->ResultParameter[8]->Value;
                $InitiatedTime              =   $callbackData->Result->ResultParameters->ResultParameter[9]->Value;
                $OriginatorConversationID   =   $callbackData->Result->ResultParameters->ResultParameter[10]->Value;
                $CreditPartyName            =   $callbackData->Result->ResultParameters->ResultParameter[11]->Value;
                $DebitPartyName             =   $callbackData->Result->ResultParameters->ResultParameter[12]->Value;

                $result=array(
                                "resultCode"                =>  $resultCode,
                                "resultDesc"                =>  $resultDesc,
                                "originatorConversationID"  =>  $originatorConversationID,
                                "conversationID"            =>  $conversationID,
                                "transactionID"             =>  $transactionID,
                                "ReceiptNo"                 =>  $ReceiptNo,
                                "ConversationID"            =>  $ConversationID,
                                "FinalisedTime"             =>  $FinalisedTime,
                                "Amount"                    =>  $Amount,
                                "TransactionStatus"         =>  $TransactionStatus,
                                "ReasonType"                =>  $ReasonType,
                                "TransactionReason"         =>  $TransactionReason,
                                "DebitPartyCharges"         =>  $DebitPartyCharges,
                                "DebitAccountType"          =>  $DebitAccountType,
                                "InitiatedTime"             =>  $InitiatedTime,
                                "OriginatorConversationID"  =>  $OriginatorConversationID,
                                "CreditPartyName"           =>  $CreditPartyName,
                                "DebitPartyName"            =>  $DebitPartyName
                            );

                return json_encode($result);
            }

        public function notification($detail)
            {
                try
                    {
                        $moneyfromnumber    =   $detail['msisdn'];
                        $ref                =   $detail['ref'];
                        $amount             =   $detail['amount'];
                        $account            =   $detail['account'];
                        $channel            =   $detail['trans_type'];
                        $data               =   array(
                                                        "shortcode_id"      =>  Shortcode::where('shortcode',$detail['shortcode'])->first()->id,
                                                        "msisdn"            =>  $moneyfromnumber,
                                                        "amount"            =>  $amount,
                                                        "account"           =>  $account,
                                                        "channel"           =>  $channel,
                                                        "transaction_code"  =>  $ref,
                                                        "trans_time"        =>  $detail["trans_time"]
                                                    );
                        $shortcode          =   Shortcode::where('shortcode',$detail['shortcode'])
                                                         ->first();
                        $service            =   Service::where("shortcode_id",$shortcode->id)
                                                       ->where('prefix',Access::getprefix($account))
                                                       ->first();

                        if(is_null($service))
                            {
                                $service            =   Service::where("shortcode_id",$shortcode->id)
                                                                ->whereNull('prefix')
                                                                ->first();
                            }

                        $data['type']       =   $service->service_name;

                        $param              =   array(
                                                        "TransID"           =>  $detail["transid"],
                                                        "TransTime"         =>  $detail["trans_time"],
                                                        "TransAmount"       =>  $detail["amount"],
                                                        "BusinessShortCode" =>  $detail['shortcode'],
                                                        "BillRefNumber"     =>  $detail["account"],
                                                        "MSISDN"            =>  $detail["msisdn"],
                                                        "FirstName"         =>  $detail["firstname"],
                                                        "MiddleName"        =>  $detail["middlename"],
                                                        "LastName"          =>  $detail["lastname"]
                                                    );
                        $url                =   explode(',',$service->callback_url );

                        $trans                      =   new Transaction();
                        $trans->shortcode_id        =   $data["shortcode_id"];
                        $trans->msisdn              =   $data["msisdn"];
                        $trans->amount              =   $data["amount"];
                        $trans->account             =   $data["account"];
                        $trans->channel             =   $data["channel"];
                        $trans->transaction_code    =   $data["transaction_code"];
                        $trans->trans_time          =   $data["trans_time"];
                        $trans->type                =   $data["type"];
                        $trans->source              =   "MPESA";
                        $trans->customer_name       =   $detail["customer_name"];
                        $trans->save();
                        $this->curl_function($url, json_encode($param));
                        $this->add_numbers($detail["customer_name"],$data["msisdn"],$detail['shortcode']);
                        //$this->emailnotify($detail);
                    }
                catch(Exception $e)
                    {
                        Log::error($e->getMessage());
                    }
            }

        public function emailnotify($dt)
            {

                $eto            =   "info@taifamobile.co.ke";
                $ecc            =   ["timwasilwa2013@gmail.com","caydee209@gmail.com"];
                $esub           =   "MPESA INSTANT PAYMENT NOTIFICATION - PAYBILL NUMBER ".$dt['shortcode'];
                $data           =   json_decode(json_encode($dt));
                $data->email    =   $eto;
                $data->subject  =   $esub;
                $data->cc       =   $ecc;
                SendEmail::dispatch($data);
                return TRUE;
            }

        public function postdata($url,$data)
            {
                $client = new \GuzzleHttp\Client();
                foreach($url as $link)
                    {
                        $request = $client->post($link,  ['form_params'=>$data]);

                    }
            }

        public function curl_function($url, $param)
            {

                foreach($url as $link)
                    {
                        $ch = curl_init($link);
                        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
                        curl_setopt($ch, CURLOPT_POSTFIELDS, $param);
                        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
                        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
                        $result = curl_exec($ch);
                        curl_close($ch);
                        Log::error("Result : ".$result);
                    }
                return TRUE;
            }

        public function add_numbers($name,$phone,$shortcode)
            {
                Phone_number::firstOrCreate(['phone_number'=>$phone],["customer_name"=>$name,"shortcode"=>$shortcode]);
                return TRUE;
            }
    }
