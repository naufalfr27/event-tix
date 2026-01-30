<?php

namespace App\Services;

use App\Models\Event;

use function Symfony\Component\Clock\now;

class EventService
{
  public function createEvent(array $data, $userId)
  {
    $data['user_id'] = $userId;
    
    $event = Event::create($data);

    return $event;
  }

  public function updateEvent(array $data, Event $event)
  {
    $event->update($data);
    
    return $event;
  }

  public function getEventsByUserId($userId)
  {
    return Event::with('user')->where('user_id', $userId)->get();
  }

  public function getAllEvents()
  { 
    return Event::with('user')->where('quota', '>', 0)->where('date', '>', now())->get();
  }
}