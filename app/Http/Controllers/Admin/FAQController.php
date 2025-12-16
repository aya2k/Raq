<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FAQ;
use App\Http\Requests\FAQRequest;
use App\Http\Requests\UpdateFaqRequest;
use App\Http\Resources\FAQResource;
use App\Http\Requests\StoreFaqRequest;

class FAQController extends Controller
{
    public function index()
    {
         $Faqs=FAQ::latest()->get();
        return view('admin.faq.index', compact('Faqs'));
    }

     public function create()
    {
        return view('admin.faq.create');
    }



    public function store(StoreFaqRequest $request)
    {
        $faq =FAQ::create([
            'question' => $request->question,
            'answer'   => $request->answer, 
        ]);

        return redirect()->route('admin.faqs.index')
            ->with('success', 'تم إضافة السؤال بنجاح');
    }


     public function edit(FAQ $faq)
    {
        return view('admin.faq.edit', compact('faq'));
    }

    public function show(FAQ $faq)
    {
        return new FaqResource($faq);
    }

    public function update(UpdateFaqRequest $request, FAQ $faq)
    {
        $faq->update($request->validated());

      
        if ($request->wantsJson()) {
            return new FaqResource($faq);
        }

        
        return redirect()->route('admin.faqs.index')
            ->with('success', 'تم تعديل السؤال بنجاح');
    }

    public function destroy(Request $request, FAQ $faq)
    {
        $faq->delete();

        if ($request->wantsJson()) {
            return response()->json(['message' => 'تم الحذف بنجاح']);
        }

        return redirect()->route('admin.faqs.index')
            ->with('success', 'تم حذف السؤال بنجاح');
    }
}
