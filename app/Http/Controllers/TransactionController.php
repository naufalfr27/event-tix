<?php

namespace App\Http\Controllers;

use App\Http\Requests\Transaction\StoreRequest;
use App\Http\Resources\TransactionResource;
use App\Services\TransactionService;
use Exception;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    protected $transactionService;

    public function __construct(TransactionService $transactionService)
    {
        $this->transactionService = $transactionService;
    }

    public function store(StoreRequest $request)
    {
        $validated = $request->validated();

        $user = $request->user()->id;

        try {
            $transaction = $this->transactionService->createTransaction($validated, $user);

            return response()->json([
                'message' => 'Transaction created successfully',
                'transaction' => new TransactionResource($transaction),
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function index(Request $request)
    {
        $user = $request->user()->id;

        $transaction = $this->transactionService->getTransactions($user);

        return response()->json([
            'message' => 'Transactions retrieved successfully',
            'transactions' => TransactionResource::collection($transaction),
        ]);
    }
}
