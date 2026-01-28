<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Bankcard; // از مدل درست استفاده می‌کنیم
use Illuminate\Http\Request;

class BankcardController extends Controller
{
    public function index()
    {
        // فقط کارت‌های کاربری که لاگین کرده را برمی‌گرداند
        return response()->json(
            Bankcard::where('user_id', auth()->id())
                ->orderBy('created_at', 'desc')
                ->get()
        );
    }

 public function store(Request $request) {
    try {
        $userId = auth()->id();
        
        // چک کن که آیا کاربر لاگین هست یا نه
        if (!$userId) {
            return response()->json(['message' => 'کاربر یافت نشد. لطفا مجدد لاگین کنید.'], 401);
        }

        $card = Bankcard::create([
            'number'  => $request->number,
            'bank'    => $request->bank,
            'color'   => $request->color ?? '#1d4ed8',
            'cvv2'    => $request->cvv2,
            'expiry'  => $request->expiry,
            'balance' => $request->balance ?? 0,
            'user_id' => $userId, 
        ]);
        
        return response()->json($card, 201);
    } catch (\Exception $e) {
        // این بخش بهت میگه دقیقا چه خطایی رخ داده
        return response()->json(['message' => 'خطای دیتابیس: ' . $e->getMessage()], 500);
    }
}

    public function update(Request $request, $id)
    {
        // ابتدا مطمئن می‌شویم کارت متعلق به خود کاربر است
        $card = Bankcard::where('user_id', auth()->id())->findOrFail($id);
        $card->update($request->all());
        
        return response()->json($card);
    }

    public function destroy($id)
    {
        $card = Bankcard::where('user_id', auth()->id())->findOrFail($id);
        $card->delete();

        return response()->json(['message' => 'کارت بانکی با موفقیت حذف شد']);
    }
}