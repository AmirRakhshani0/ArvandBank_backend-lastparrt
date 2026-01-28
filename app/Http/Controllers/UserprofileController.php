<?php

namespace App\Http\Controllers;

use App\Models\userprofile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdateRequest;
use App\Http\Requests\UserprofileSaveValidation;
use App\Http\Resources\UserprofileSaveResource;
use App\Http\Resources\Updateresource;

class UserprofileController extends Controller
{

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = userprofile::where('username', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'اطلاعات ورود اشتباه است.'], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'خوش آمدید',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ]);
    }


    public function save(UserprofileSaveValidation $request)
    {
        try {
            // 1. دریافت داده‌های تایید شده از Validation
            $validatedData = $request->validated();

            // 2. هش کردن پسورد (اگر در ریکوئست ولیدیشن هش نشده است)
            $validatedData['password'] = Hash::make($request->password);

            // 3. تولید UserCode (اگر از سمت فرانت نمی‌آید، اینجا خودکار بساز)
            if (!isset($validatedData['UserCode'])) {
                $validatedData['UserCode'] = 'USR-' . strtoupper(uniqid());
            }

            // 4. ایجاد کاربر در دیتابیس
            $user = userprofile::create($validatedData);

            // 5. مدیریت آپلود عکس (اگر ارسال شده باشد)
            if ($request->hasFile('image_url')) {
                // ذخیره در فولدر UserImage در دیسک public
                $path = $request->file('image_url')->store('UserImage', 'public');

                // آپدیت مسیر عکس در دیتابیس
                $user->update(['image_url' => $path]);
            }

            // 6. صدور توکن Sanctum برای لاگین خودکار
            $token = $user->createToken('auth_token')->plainTextToken;

            // 7. بازگشت پاسخ موفقیت‌آمیز به همراه توکن
            return response()->json([
                'status' => true,
                'message' => 'حساب کاربری با موفقیت ایجاد شد',
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => new UserprofileSaveResource($user)
            ], 201);

        } catch (\Exception $e) {
            // مدیریت خطاهای پیش‌بینی نشده
            return response()->json([
                'status' => false,
                'message' => 'خطایی در ثبت‌نام رخ داد',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function me(Request $request)
{

    return response()->json([
        'status' => true,
        'data' => $request->user()
    ]);
}

    public function index()
    {
        return response()->json([
            'message' => 'لیست کاربران',
            'data' => userprofile::all()
        ]);
    }


    public function show(userprofile $userprofile)
    {
        $userToken = $userprofile->createToken('userprofile | Api');
        return response()->json([
           'message'=> 'User Found and new Token generated!',
            'token'=> $userToken->plainTextToken,
            'data'=> $userprofile
        ] , 200);
    }




// public function update(Request $request, Userprofile $userprofile)
// {
//     // ۱. آپدیت فیلدهای متنی (از دیتای فرم)
//     // دقت کن نام کلیدها با نام فیلدهای دیتابیس یکی باشد
//     $userprofile->update([
//         'address' => $request->address,
//         'email'   => $request->email,
//         'phone'   => $request->phone,
//     ]);

//     // ۲. مدیریت عکس پروفایل
//     if ($request->hasFile('image_url')) {
//         // حذف عکس قبلی برای جلوگیری از پر شدن حافظه (اختیاری)
//         if ($userprofile->image_url && Storage::disk('public')->exists($userprofile->image_url)) {
//             Storage::disk('public')->delete($userprofile->image_url);
//         }

//         // ذخیره عکس جدید و دریافت مسیر آن
//         $path = $request->file('image_url')->store('UserImage', 'public');

//         // آپدیت فیلد عکس در دیتابیس
//         $userprofile->update(['image_url' => $path]);
//     }

//     // ۳. ارسال پاسخ به ری‌اکت
//     return response()->json([
//         'status' => true,
//         'message' => 'اطلاعات با موفقیت به‌روزرسانی شد',
//         'user' => $userprofile
//     ], 200);
// }
public function update(Request $request, $id)
{
    $user = Userprofile::find($id);

    if (!$user) {
        return response()->json(['message' => 'کاربر پیدا نشد'], 404);
    }

    $user->update([
        'address' => $request->address,
        'email'   => $request->email,
        'phone'   => $request->phone,
    ]);

    if ($request->hasFile('image_url')) {
        $path = $request->file('image_url')->store('UserImage', 'public');
        $user->update(['image_url' => $path]);
    }

    return response()->json(['message' => 'اوکی شد', 'user' => $user]);
}



    public function delete(userprofile $userprofile)
    {
        $userprofile->delete();
        return response()->json(['message' => 'User deleted!']);
    }
}
