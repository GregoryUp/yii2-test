<?php

namespace app\components;

use Yii;
use yii\base\Component;
use app\models\Subscription;

class SmsPilotService extends Component
{
    public string $apiKey = '';
    public string $sender = 'INFORM';
    public string $apiUrl = 'https://smspilot.ru/api.php';

    public function send(string $phone, string $message): bool
    {
        $params = [
            'send' => $message,
            'to' => $phone,
            'from' => $this->sender,
            'apikey' => $this->apiKey,
            'format' => 'json',
        ];

        $url = $this->apiUrl . '?' . http_build_query($params);

        $context = stream_context_create([
            'http' => ['timeout' => 10],
        ]);

        $response = @file_get_contents($url, false, $context);
        if ($response === false) {
            Yii::error("SmsPilot: failed to send SMS to {$phone}", __METHOD__);
            return false;
        }

        $result = json_decode($response, true);
        if (isset($result['error'])) {
            Yii::error("SmsPilot error: " . ($result['error']['description'] ?? 'unknown'), __METHOD__);
            return false;
        }

        Yii::info("SmsPilot: SMS sent to {$phone}", __METHOD__);
        return true;
    }

    /**
     * Notify all subscribers of given authors about a new book.
     */
    public function notifySubscribers(array $authorIds, string $bookTitle): void
    {
        if (empty($authorIds)) {
            return;
        }

        $subscriptions = Subscription::find()
            ->where(['author_id' => $authorIds])
            ->with('author')
            ->all();

        foreach ($subscriptions as $subscription) {
            $authorName = $subscription->author->fullName;
            $message = "Новая книга автора {$authorName}: \"{$bookTitle}\"";
            $this->send($subscription->phone, $message);
        }
    }
}
