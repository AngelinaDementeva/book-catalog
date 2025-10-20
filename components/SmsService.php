<?php

namespace app\components;

use Yii;
use yii\base\Component;
use yii\httpclient\Client;

class SmsService extends Component
{
    public $apiKey;
    public $sender;
    public $apiUrl = 'https://smspilot.ru/api.php';

    public function init()
    {
        parent::init();
        $this->apiKey = Yii::$app->params['smsPilotApiKey'] ?? 'test';
        $this->sender = Yii::$app->params['smsPilotSender'] ?? 'BookCatalog';
    }

    public function sendNewBookNotification($phone, $book, $author)
    {
        $message = "Новая книга от {$author->full_name}: {$book->title} ({$book->publication_year})";
        
        return $this->sendSms($phone, $message);
    }

    public function sendSms($phone, $message)
    {
        $client = new Client();
        
        try {
            $response = $client->createRequest()
                ->setMethod('POST')
                ->setUrl($this->apiUrl)
                ->setData([
                    'send' => $message,
                    'to' => $phone,
                    'from' => $this->sender,
                    'apikey' => $this->apiKey,
                    'format' => 'json'
                ])
                ->send();

            if ($response->isOk) {
                $data = $response->data;
                if (isset($data['error'])) {
                    Yii::error('SMS Error: ' . $data['error'], __METHOD__);
                    return false;
                }
                return true;
            }
        } catch (\Exception $e) {
            Yii::error('SMS Exception: ' . $e->getMessage(), __METHOD__);
        }
        
        return false;
    }
}
