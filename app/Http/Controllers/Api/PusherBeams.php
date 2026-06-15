<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Services\PusherBeamsService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class PusherBeams
 * @package App\Http\Controllers\Api
 */
class PusherBeams extends Controller
{
    /** @var PusherBeamsService */
    protected $pusherBeamsService;

    /**
     * PusherBeams constructor.
     * @param PusherBeamsService $pusherBeamsService
     */
    public function __construct(PusherBeamsService $pusherBeamsService)
    {
        $this->pusherBeamsService = $pusherBeamsService;
    }

    /**
     * @param Request $request
     * @return Response
     * @throws \Exception
     */
    public function auth(Request $request): Response
    {
        $userID = $request->user()->id; // If you use a different auth system, do your checks here
        $userIDinQueryParam = Input::get('user_id');

        if ($userID != $userIDinQueryParam) {
            return response('Inconsistent request', Response::HTTP_UNAUTHORIZED);
        } else {
            $beamsToken = $this->pusherBeamsService->generateToken($userID);
            return response()->json($beamsToken);
        }
    }
}