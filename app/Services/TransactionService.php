<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Transaction;
use Exception;
use Illuminate\Support\Facades\DB;

class TransactionService
{
  public function createTransaction(array $data, $userId)
  {   
    $transaction = DB::transaction(function () use ($data, $userId) {
      $event = Event::lockForUpdate()->findOrFail($data['event_id']);  

      // cek apakah user yang login adalah pemilik event
      if ($event->user_id === $userId) {
        throw new Exception("You can't buy your own event");
      }

      // cek quota event
      if($event->quota >= $data['quantity'] && $data['quantity'] > 0) {
        $event->decrement('quota', $data['quantity']);        

        $transaction = Transaction::create([
          'user_id' => $userId,
          'event_id' => $data['event_id'],
          'quantity' => $data['quantity'],
          'total_price' => $event->price * $data['quantity'],
          'status' => 'paid',
          'invoice_number' => 'INV-' . time() . '-' . mt_rand(100, 999),
        ]);
        
        return $transaction;
      } else {
        throw new Exception("Event quota is not enough");
      }          
    });

    return $transaction;
  }

  public function getTransactions($userId)
  {
    return Transaction::with(['user', 'event'])->where('user_id', $userId)->get();
  }
}