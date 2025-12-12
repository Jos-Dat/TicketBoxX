<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Redis;

class WaitingRoomMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    /**
     *nếu số người dùng vượt quá giới hạn, chuyển hướng đến trang phòng chờ
     * cách hoạt động: 
     * push sessionId vào Redis list
     * nếu user đc pop vào 'green list' thì cho vào trang booking 
     */
    public function handle(Request $request, Closure $next)
    {
        // chỉ áp dụng cho router đặt vé
        if ($request->is('events/*/register')) {
           $eventId = $request->route('id')?? $request->route('event'); // tùy route
            $sessionId = session()->getId();
           $queueKey = "waiting_room:EVENT:{$eventId}";

           // nếu queue tồn tại và dài hơn giới hạn
           $length = Redis::llen($queueKey);
              $limit = config('waiting_room.limit', 500); // giới hạn mặc định 500
              if ($length >= $limit) {
                    // thêm session vào queue nếu chưa có
                    if (!Redis::lpos($queueKey, $sessionId)) {
                        Redis::rpush($queueKey, $sessionId);
                    }
                    // tính vị trí trong queue
                    $position = Redis::llen($queueKey) - Redis::lpos($queueKey, $sessionId);
                    
                    // chuyển hướng đến trang phòng chờ
                    return response()->view('waiting_room', ['position' => $position, 'eventId' => $eventId]);
            }
        }
        return $next($request);
    }
}