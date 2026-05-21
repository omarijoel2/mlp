<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Log;

class CheckIpMiddleware
    {
        /**
         * Handle an incoming request.
         *
         * @param  \Illuminate\Http\Request  $request
         * @param  \Closure  $next
         * @return mixed
         */public $whiteIps = [     '127.0.0.1',
                                    '198.211.113.248',
                                    '196.201.214.200',
                                    '196.201.214.206',
                                    '196.201.213.114',
                                    '196.201.214.207',
                                    '196.201.214.208',
                                    '196.201.213.44',
                                    '196.201.212.127',
                                    '196.201.212.128',
                                    '196.201.212.129',
                                    '196.201.212.132',
                                    '196.201.212.136',
                                    '196.201.212.138',
                                    '196.201.212.74'
                                ];
        public function handle($request, Closure $next)
            {
                if (!in_array($request->ip(), $this->whiteIps))
                    {
                        Log::info('Blocked IP ADDRESS : '.$request->ip());
                        //return abort(403, 'your ip address is not valid.');
                    }
                return $next($request);
            }
    }
