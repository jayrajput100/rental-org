<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require BASEPATH  . '/vendor/autoload.php';
require BASEPATH .'/storage.php';

class Xero_Connect_cntrl extends MY_Controller 
{
  public function __construct()
  {
     parent::__construct();
     $storage = new StorageClass();
  }
  public function connect()
  {
	  	if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
	    {
	        redirect("");
	    }
	    else
	    {
	    	unset($_SESSION['current_user']);
            $_SESSION["current_user"] = "admin";
            $data['notification']=admin_notification($this->session->userdata('id'),'A');
		    $data['admin_driver_notification']=admin_driver_notification($this->session->userdata('id'),'A');
		    $this->load->view('layout/admin_header',$data);
		    $this->load->view('layout/admin_sidebar');
		    $this->load->view('xero_connect/xero_connect',$data);
	    }	
  }
  public function xero_connect_start()
  {  
  	
  	// Intilize Parameter
  	  $clientId = '6CD01BC00C234F03BB0571A2150CA9D7';
      $clientSecret = '[REDACTED]';
      $redirectUri = 'https://www.jbmedical.com.au/appdemo/xero_connect_end';
    //
      $provider = new \League\OAuth2\Client\Provider\GenericProvider([
	    'clientId'                => $clientId,   
	    'clientSecret'            => $clientSecret,
	    'redirectUri'             => $redirectUri,
	    'urlAuthorize'            => 'https://login.xero.com/identity/connect/authorize',
	    'urlAccessToken'          => 'https://identity.xero.com/connect/token',
	    'urlResourceOwnerDetails' => 'https://api.xero.com/api.xro/2.0/Invoices'
	 ]);
     $options = [
	      'scope' => ['openid email profile offline_access assets projects accounting.settings accounting.transactions accounting.contacts accounting.journals.read accounting.reports.read accounting.attachments']
	  ];

	  // This returns the authorizeUrl with necessary parameters applied (e.g. state).
	  $authorizationUrl = $provider->getAuthorizationUrl($options);

	  // Save the state generated for you and store it to the session.
	  // For security, on callback we compare the saved state with the one returned to ensure they match.
	  $_SESSION['oauth2state'] = $provider->getState();

	  // Redirect the user to the authorization URL.
	  header('Location: ' . $authorizationUrl);
	  exit();   
	 
  }
  public function xero_connect_end()
  {
	  	$provider = new \League\OAuth2\Client\Provider\GenericProvider([
	    'clientId'                => '6CD01BC00C234F03BB0571A2150CA9D7',
	    'clientSecret'            => '[REDACTED]',
	    'redirectUri'             =>  'https://www.jbmedical.com.au/appdemo/xero_connect_end',
	    'urlAuthorize'            => 'https://login.xero.com/identity/connect/authorize',
	    'urlAccessToken'          => 'https://identity.xero.com/connect/token',
	    'urlResourceOwnerDetails' => 'https://api.xero.com/api.xro/2.0/Organisation'
	    ]);
	    // If we don't have an authorization code then get one
		if (!isset($_GET['code'])) 
		{
		    echo "Something went wrong, no authorization code found";
		    //exit("Something went wrong, no authorization code found");

		  // Check given state against previously stored one to mitigate CSRF attack
		}
		elseif (empty($_GET['state']) || ($_GET['state'] !== $_SESSION['oauth2state'])) 
		{
          echo "Invalid State";
          unset($_SESSION['oauth2state']);
          //exit('Invalid state');
        }
        else
        {
        	try 
        	{
              $accessToken = $provider->getAccessToken('authorization_code', [
		        'code' => $_GET['code']
		      ]);
             
		      $config = XeroAPI\XeroPHP\Configuration::getDefaultConfiguration()->setAccessToken( (string)$accessToken->getToken() );
		      $identityInstance = new XeroAPI\XeroPHP\Api\IdentityApi(
		        new GuzzleHttp\Client(),
		        $config
		      );

		      $result = $identityInstance->getConnections();
               $storage = new StorageClass();
		      // Save my tokens, expiration tenant_id
		      $storage->setToken(
		          $accessToken->getToken(),
		          $accessToken->getExpires(),
		          $result[0]->getTenantId(),
		          $accessToken->getRefreshToken(),
		          $accessToken->getValues()["id_token"]
		      );
		       //header('Location: ' . './authorizedResource.php');
		      redirect("dashboard");
              // exit();
        	}
        	catch (\League\OAuth2\Client\Provider\Exception\IdentityProviderException $e) 
        	{
                echo "Callback failed";
                //exit();
            }
        		
        }	

  }
 
}  	