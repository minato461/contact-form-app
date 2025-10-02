<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        // 検索クエリの開始
        $query = Contact::query()->with('category');

        // 1. 名前またはメールアドレスでの検索 (キーワード検索)
        $keyword = $request->input('keyword');
        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                // フルネーム検索 (スペース区切りを想定)
                $nameParts = explode(' ', $keyword);
                if (count($nameParts) === 2) {
                    $q->orWhere(DB::raw("CONCAT(last_name, ' ', first_name)"), 'like', "%{$keyword}%");
                }

                // 姓または名での部分一致検索
                $q->orWhere('last_name', 'like', "%{$keyword}%")
                ->orWhere('first_name', 'like', "%{$keyword}%")
                  // メールアドレスでの検索
                ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        // 2. 性別での検索 (gender: 1=全て, 2=男性, 3=女性, 4=その他)
        $gender = $request->input('gender');
        if (!empty($gender) && $gender != '1') { // 「全て」(1) 以外の場合に絞り込み
            // Viewの値 (2, 3, 4) をDBの値 (1, 2, 3) にマッピング
            $dbGenderValue = null;
            if ($gender == '2') $dbGenderValue = 1; // 男性
            if ($gender == '3') $dbGenderValue = 2; // 女性
            if ($gender == '4') $dbGenderValue = 3; // その他

            if ($dbGenderValue !== null) {
                $query->where('gender', $dbGenderValue);
            }
        }

        // 3. お問い合わせ種類での検索
        $category_id = $request->input('category_id');
        if (!empty($category_id)) {
            $query->where('category_id', $category_id);
        }

        // 4. 日付での検索
        $date = $request->input('date');
        if (!empty($date)) {
            try {
                // Carbonを使用して日付をパースし、その日の00:00:00から23:59:59の範囲で検索
                $dateStart = Carbon::parse($date)->startOfDay();
                $dateEnd = Carbon::parse($date)->endOfDay();
                $query->whereBetween('created_at', [$dateStart, $dateEnd]);
            } catch (\Exception $e){}
        }

        $contacts = $query->orderBy('created_at', 'desc')->paginate(7);

        return view('admin', compact('contacts'));
    }

    public function detail($id)
    {
        $contact = Contact::with('category')->find($id);

        if (!$contact) {
            return redirect()->route('admin.index')->with('error', '指定されたお問い合わせが見つかりませんでした。');
        }

        return view('admin.detail', compact('contact'));
    }

    public function destroy(Request $request)
    {
        $id = $request->input('id');
        $contact = Contact::find($id);

        if ($contact) {
            $contact->delete();
            return redirect()->route('admin.index')->with('success', 'お問い合わせを削除しました。');
        }

        return redirect()->route('admin.index')->with('error', '削除対象のお問い合わせが見つかりませんでした。');
    }
}