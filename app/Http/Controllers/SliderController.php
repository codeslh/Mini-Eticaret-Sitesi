<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SliderModel;
use Illuminate\Support\Str;
use Exception;

class SliderController extends Controller
{
    public function getDataSliders()
    {
        $slider = SliderModel::get();
        return view('adminlte.pages.sliders', compact('slider'));
    }

    public function getDataSlidersForEdit($slider_secret_id)
    {
        $slider = SliderModel::where('slider_secret_id', $slider_secret_id)->firstOrFail();
        return view('adminlte.pages.sliders-edit', compact('slider'));
    }

    public function AddSlider(Request $request)
    {
        $request->validate(
            [
                "slider_photo" => "required|image|mimes:jpeg,png,jpg|max:5120",
                "slider_title" => "required|string|max:100",
                "slider_description" => "required|string",
            ],
            [
                "slider_photo.required" => "Slider fotoğrafı zorunludur",
                "slider_photo.image" => "Dosya türü fotoğraf olmak zorundadır",
                "slider_photo.mimes" => "Slider fotoğrafı izin verilen türlerde olmalıdır.",
                "slider_photo.max" => "Slider fotoğrafı izin verilen boyutu geçemez.",
                "slider_title.required" => "Slider başlığı zorunludur",
                "slider_title.string" => "Slider başlığı metin olmalıdır.",
                "slider_title.max" => "Slider başlığı 100 karakteri geçmemelidir.",
                "slider_description.required" => "Slider açıklaması zorunludur",
                "slider_description.string" => "Slider açıklaması metin olmalıdır.",
            ]
        );

        if ($request->hasFile('slider_photo')) {
            $file = $request->file('slider_photo');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/slider'), $fileName);
        } else {
            return redirect()->back()->with('error', 'Fotoğraf eklenirken bir hata oluştu.');
        }

        try {
            SliderModel::create([
                "slider_title" => $request->input('slider_title'),
                "slider_description" => $request->input('slider_description'),
                "slider_photo" => $fileName,
                "slider_secret_id"  => Str::random(16),
            ]);
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Slider eklenirken bir problem oluştu: ' . $e->getMessage());
        }

        return redirect()->route('admin.sliders')->with('success', 'Slider başarıyla eklendi.');
    }

    public function EditSlider(Request $request, $slider_secret_id)
    {
        $updateSlider = SliderModel::where("slider_secret_id", $slider_secret_id)->first();
        if (!$updateSlider) {
            return redirect()->back()->with('error', 'Slider bulunamadı.');
        }

        $request->validate(
            [
                "slider_photo" => "nullable|image|mimes:jpeg,png,jpg|max:5120",
                "slider_title" => "required|string|max:100",
                "slider_description" => "required|string",
            ],
            [
                "slider_photo.image" => "Dosya türü fotoğraf olmak zorundadır",
                "slider_photo.mimes" => "Slider fotoğrafı izin verilen türlerde olmalıdır.",
                "slider_photo.max" => "Slider fotoğrafı izin verilen boyutu geçemez.",
                "slider_title.required" => "Slider başlığı zorunludur",
                "slider_title.string" => "Slider başlığı metin olmalıdır.",
                "slider_title.max" => "Slider başlığı 100 karakteri geçmemelidir.",
                "slider_description.required" => "Slider açıklaması zorunludur",
                "slider_description.string" => "Slider açıklaması metin olmalıdır.",
            ]
        );

        $data = $request->only(['slider_title', 'slider_description']);

        if ($request->hasFile('slider_photo')) {
            $file = $request->file('slider_photo');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/slider'), $fileName);

            if ($updateSlider->slider_photo && file_exists(public_path('uploads/slider/' . $updateSlider->slider_photo))) {
                unlink(public_path('uploads/slider/' . $updateSlider->slider_photo));
            }

            $data['slider_photo'] = $fileName;
        }

        $updateSlider->update($data);
        return redirect()->route('admin.sliders')->with('success', 'Slider başarıyla güncellendi.');
    }

    public function DeleteSlider($slider_secret_id)
    {
        $deleteSlider = SliderModel::where('slider_secret_id', $slider_secret_id)->first();

        if (empty($deleteSlider)) {
            return redirect()->back()->with('error', 'Slider bulunamadı');
        }

        try {
            if (!empty($deleteSlider->slider_photo)) {
                $fullPath = public_path('uploads/slider/' . $deleteSlider->slider_photo);
                if (file_exists($fullPath)) {
                    unlink($fullPath);
                }
            }

            $deleteSlider->delete();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Slider silinirken bir hata oluştu: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Slider başarıyla silindi.');
    }

    public function BulkDeleteSliders(Request $request)
    {
        $sliderSecretIds = $request->input('slider_secret_ids', []);

        if (empty($sliderSecretIds)) {
            return redirect()->back()->with('error', 'Silinecek slider seçilmedi.');
        }

        try {
            $sliders = SliderModel::whereIn('slider_secret_id', $sliderSecretIds)->get();

            foreach ($sliders as $slider) {
                if (!empty($slider->slider_photo)) {
                    $fullPath = public_path('uploads/slider/' . $slider->slider_photo);
                    if (file_exists($fullPath)) {
                        unlink($fullPath);
                    }
                }
                $slider->delete();
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Sliderlar toplu silinirken bir hata oluştu: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Seçilen sliderlar başarıyla silindi.');
    }
}