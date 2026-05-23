<?php

namespace App\Helpers;


use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class GroscopeHelper
{
    private $username = "M2M_4e36cfdba50769e047354341880921692";
    private $password = "447a00a55be084af370a6bc2953e951d47354341880940651";
    private $base_url = "https://dashboard.m2money.in/v1/service/payout";
    public $referenceId;
    
    // Response status constants
    const STATUS_SUCCESS = 'SUCCESS';
    const STATUS_ERROR = 'ERR';
    const STATUS_CODE_OK = 'OK';
    
    // Valid transaction purposes
    const VALID_PURPOSES = ['SALARY', 'REIMBURSEMENT', 'BONUS', 'INCENTIVE', 'CUSTOMER_REFUND', 'OTHERS'];
    
    /**
     * Create a contact in the Rafi system
     * 
     * @param array $data Contact details
     * @return array Response from API
     */
    public static function createContact(array $data): array
    {  
        // dd($data);
        $userId = $data['user_id'];
        $referenceId = $data['referenceId'] ?? 'unknown_ref';
        
        $contactData = [
            "firstName"     => $data['firstName'],
            "lastName"      => $data['lastName'] ?? '',
            "email"         => $data['email'],
            "mobile"        => $data['mobile'],
            "type"          => $data['type'],
            "accountType"   => $data['accountType'],
            "accountNumber" => $data['accountNumber'],
            "ifsc"          => $data['ifsc'],
            "bankName"      => $data['bankName'] ?? 'Yes Bank',
            "referenceId"   => $referenceId,
        ];
        
        // dd($contactData);
        
        $instance = new self();
        $url = $instance->base_url . "/contacts";
        $headers = $instance->getAuthHeaders();
    
        $result = CommonHelper::curl(
            $url, 
            "POST", 
            json_encode($contactData), 
            $headers, 
            'yes', 
            $userId, 
            'rafifintech', 
            'rafi_contact', 
            $referenceId
        );
        // dd($result);
        $responseData = json_decode($result['response'], true);
        
        $decodedResponse = json_decode($result['response']);
        
        
        


        
        
        
        
        
        
        
        // Log the response
        $instance->logAction('info', 'Rafifintech createContact response', [
            'user_id' => $userId,
            'reference_id' => $referenceId,
            'response' => $result['response']
        ]);
        
        // Check if error is about duplicate account number or reference ID
        if (isset($responseData['code']) && $responseData['code'] === '0x0203' &&
            isset($responseData['message']) &&
            (strpos($responseData['message'], 'account number has already been taken') !== false ||
             strpos($responseData['message'], 'The reference id has already been taken.') !== false)
        ) {
            // dd('HI');
            // Get existing contact from our database
            $contact = $instance->findExistingContact($data['accountNumber'], $data['ifsc'], $referenceId);
            // dd($contact);
            $contactId = $contact ? $contact->contact_id :null;
            
            if ($contactId) {
                return [
                    'data' => (object)[
                        'statuscode' => self::STATUS_CODE_OK,
                        'status' => self::STATUS_SUCCESS,
                        'message' => 'Recovered existing contact',
                        'data' => (object)[
                            'contactId' => $contactId
                        ]
                    ],
                    'is_existing' => true
                ];
            }
            
            return $instance->createErrorResponse('Contact Error', 'Could not recover existing contact information');
        } elseif (isset($decodedResponse->data->contactId)) {
            // Successfully created contact, save to database
            $instance->saveContactToDatabase($userId, $referenceId, $data, $decodedResponse->data->contactId, $result['response']);
        }
        
        return ['data' => $decodedResponse];
    }
    
    /**
     * Find existing contact in our database
     * 
     * @param string $accountNumber Account number
     * @param string $ifsc IFSC code
     * @param string $referenceId Reference ID
     * @return object|null Contact record if found
     */
    private function findExistingContact(string $accountNumber, string $ifsc, string $referenceId)
    {
        return DB::table('rafifintech_contacts')
            ->where(function($query) use ($accountNumber, $ifsc, $referenceId) {
                $query->where(function($q) use ($accountNumber, $ifsc) {
                    $q->where('account_number', $accountNumber)
                      ->where('ifsc', $ifsc);
                })
                ->orWhere('contact_reference_id', $referenceId);
            })
            ->first();
    }
    
    /**
     * Save contact information to database
     * 
     * @param int $userId User ID
     * @param string $referenceId Reference ID
     * @param array $data Contact data
     * @param string $contactId Rafi contact ID
     * @param string $responseData Full API response
     * @return void
     */
    private function saveContactToDatabase(int $userId, string $referenceId, array $data, string $contactId, string $responseData): void
    {
        DB::table('rafifintech_contacts')->insert([
            'user_id' => $userId,
            'contact_reference_id' => $referenceId,
            'account_number' => $data['accountNumber'],
            'ifsc' => $data['ifsc'],
            'contact_id' => $contactId,
            'first_name' => $data['firstName'],
            'last_name' => $data['lastName'] ?? '',
            'email' => $data['email'],
            'mobile' => $data['mobile'],
            'account_type' => $data['accountType'],
            'bank_name' => $data['bankName'] ?? 'Yes Bank',
            'response_data' => $responseData,
            'created_at' => now()
        ]);
    }
    
    /**
     * Create an order in the Rafi system with contact validation
     * 
     * @param array $orderData Order details
     * @return array Response from API
     */
    public function createOrder($orderData)
    {
        \Log::info('order data is',[$orderData->contact_id]);
        $userId = $orderData->user_id;
        $orderRefId = $orderData->order_ref_id;
        $contactRefId = $orderData->contact_id;
        $this->referenceId = $orderData->client_ref_id ?? uniqid('ref_');
        
        // Validate order exists
        $order = $this->getOrderByRefId($userId, $orderRefId);
        if (!$order) {
            return $this->createErrorResponse('Order not found', 'No matching order found.');
        }
    
        try {
            // Validate and get contact
            if (!$contactRefId) {
                throw new Exception("No contact_id provided in orderData.");
            }
    
            $contact = $this->getActiveContactById($contactRefId);
            if (!$contact) {
                throw new Exception("No active contact found with contact_id: $contactRefId");
            }
            
            // Check if contact already exists in Rafifintech
            $contactId = $this->getOrCreateContact($contact, $userId, $orderRefId);
            // dd($contactId);
            // Create order using the contact
            return $this->processOrderCreation($orderData, $contactId, $orderRefId, $userId);
            
        } catch (Exception $e) {
            $this->logAction('error', 'Exception during createOrder flow', [
                'call_type' => 'rafi_order_with_contact',
                'order_ref_id' => $orderRefId,
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);
    
            return $this->createErrorResponse('Order failed', $e->getMessage());
        }
    }
    
    /**
     * Get or create contact at Rafi
     *
     * @param object $contact Contact record
     * @param int $userId User ID
     * @param string $orderRefId Order reference ID
     * @return string Contact ID
     * @throws Exception If contact creation fails
     */
    private function getOrCreateContact(object $contact, int $userId, string $orderRefId): string
    {
        // Check if contact already exists in Rafifintech
        $existingRafiContact = DB::table('rafifintech_contacts')
            ->where('account_number', $contact->account_number)
            ->where('ifsc', $contact->ifsc)
            ->first();
            
        if ($existingRafiContact) {
            // Use existing contact ID
            $contactId = $existingRafiContact->contact_id;
            
            $this->logAction('info', 'Using existing Tejopay contact', [
                'call_type' => 'rafi_existing_contact',
                'order_ref_id' => $orderRefId,
                'user_id' => $userId,
                'contact_id' => $contactId,
            ]);
            
            return $contactId;
        } 
        
        // Create contact at Rafi
        return $this->processContactCreation($contact, $userId, $orderRefId);
    }
    
    /**
     * Get order by reference ID
     *
     * @param int $userId User ID
     * @param string $orderRefId Order reference ID
     * @return object|null Order record if found
     */
    private function getOrderByRefId(int $userId, string $orderRefId)
    {
        return DB::table('orders')
            ->where('order_ref_id', $orderRefId)
            ->where('user_id', $userId)
            ->first();
    }
    
    /**
     * Get active contact by ID
     *
     * @param string $contactRefId Contact reference ID
     * @return object|null Contact record if found
     */
    private function getActiveContactById(string $contactRefId)
    {
        return DB::table('rafifintech_contacts')
            ->where('contact_id', (string) $contactRefId)
           
            ->first();
    }
    
    /**
     * Process contact creation at Rafi
     *
     * @param object $contact Contact record
     * @param int $userId User ID
     * @param string $orderRefId Order reference ID
     * @return string Contact ID
     * @throws Exception If contact creation fails
     */
    private function processContactCreation(object $contact, int $userId, string $orderRefId): string
    {
        $contactData = [
            'firstName'     => $contact->first_name,
            'lastName'      => $contact->last_name ?? '',
            'email'         => $contact->email,
            'mobile'        => $contact->phone,
            'type'          => $contact->type,
            'accountType'   => $contact->account_type,
            'accountNumber' => $contact->account_number,
            'account_ifsc'          => $contact->account_ifsc,
            'bankName'      => $contact->bankName ?? 'Yes Bank',
            'referenceId'   => $this->referenceId,
            'user_id'       => $userId,
        ];

        $contactResponse = self::createContact($contactData);
        // dd($contactResponse);
        // Check if this is returning an existing contact
        if (isset($contactResponse['is_existing']) && $contactResponse['is_existing']) {
            $this->logAction('info', 'Using existing contact from database', [
                'call_type' => 'rafi_contact_existing',
                'order_ref_id' => $orderRefId,
                'user_id' => $userId
            ]);
        }
        
        $contactId = $contactResponse['data']->data->contactId ?? null;

        if (!$contactId) {
            throw new Exception("Contact ID not returned from createContact.");
        }

        $this->logAction('success', 'Contact processed before order', [
            'call_type' => 'rafi_contact_process',
            'order_ref_id' => $orderRefId,
            'user_id' => $userId,
            'contact_id' => $contactId,
        ]);
        
        return $contactId;
    }
    
    /**
     * Process order creation at Rafi
     *
     * @param array $orderData Order data
     * @param string $contactId Contact ID
     * @param string $orderRefId Order reference ID
     * @param int $userId User ID
     * @return array API response
     */
    private function processOrderCreation( $orderData, string $contactId, string $orderRefId, int $userId): array
    {
        // Normalize purpose
        $purpose = strtoupper($orderData['amount']->purpose ?? 'OTHERS');
        if (!in_array($purpose, self::VALID_PURPOSES)) {
            $purpose = ($purpose == 'REFUND') ? 'CUSTOMER_REFUND' : 'OTHERS';
        }

        $mode = strtoupper($orderData['mode'] ?? 'IMPS');

        $orderPayload = [
            "amount"       => $orderData['amount'],
            "purpose"      => $purpose,
            "mode"         => $mode,
            "contactId"    => $contactId,
            "clientRefId"  => $orderRefId,
        ];

        $url = $this->base_url . "/orders";
        $headers = $this->getAuthHeaders();
        
        
        \Log::info('request is',[json_encode($orderPayload)]);

        $result = CommonHelper::curl(
            $url, 
            "POST", 
            json_encode($orderPayload), 
            $headers, 
            'yes', 
            $userId, 
            'rafifintech', 
            'rafi_order', 
            $orderRefId
        );
        
        \Log::info('url is ',[$url]);
        
        \Log::info('response',[$result]);
        $this->logAction('info', 'Order creation response', [
            'order_ref_id' => $orderRefId,
            'user_id' => $userId,
            'response' => $result['response']
        ]);
        
        return ['data' => json_decode($result['response'])];
    }
    
    /**
     * Create standardized error response
     *
     * @param string $status Error status
     * @param string $message Error message
     * @return array Formatted error response
     */
    private function createErrorResponse(string $status, string $message): array
    {
        return [
            'data' => (object)[
                'statuscode' => self::STATUS_ERROR,
                'status' => $status,
                'message' => $message,
                'trans_status' => 'failed',
                'refno' => null,
                'rrn' => null
            ]
        ];
    }
    
    /**
     * Get authentication headers for API requests
     *
     * @return array Headers array
     */
    private function getAuthHeaders(): array
    {
        return [
            "Content-Type:application/json",
            "Authorization: Basic " .base64_encode("$this->username:$this->password"),
        ];
    }
    
    /**
     * Log actions for tracking and debugging
     *
     * @param string $eventType Event type (info, error, success)
     * @param string $message Log message
     * @param array $context Additional context
     * @return void
     */
    private function logAction(string $eventType, string $message, array $context = []): void
    {
        try {
            DB::table('checkoutlogs')->insert([
                'event_type' => $eventType,
                'message' => $message,
                'context' => json_encode($context),
                'created_at' => now()
            ]);
        } catch (Exception $e) {
            // If logging fails, don't fail the job, just write to Laravel log
            Log::error('Failed to write to checkoutlogs table', [
                'error' => $e->getMessage(),
                'event_type' => $eventType,
                'message' => $message
            ]);
        }
    }
}