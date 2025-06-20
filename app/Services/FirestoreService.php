<?php
namespace App\Services;
use Google\Cloud\Firestore\FirestoreClient;

class FirestoreService
{
    protected FirestoreClient $firestore;

    public function __construct()
    {
        $this->firestore = new FirestoreClient([
            'projectId' => env('FIREBASE_PROJECT_ID'),
        ]);
    }

    public function getDocuments(string $collection)
    {
        return $this->firestore->collection($collection)->documents();
    }
}