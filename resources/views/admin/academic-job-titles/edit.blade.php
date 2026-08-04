<x-app-layout :title="__('admin.edit_academic_job_title')">
    <div class="max-w-lg">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="font-semibold text-gray-800">{{ __('admin.edit_academic_job_title') }}</h2>
                <a href="{{ route('academic-job-titles.index') }}"
                    class="text-sm text-gray-500 hover:text-gray-700">{{ __('app.lbl_back') }}</a>
            </div>
            <form method="POST" action="{{ route('academic-job-titles.update', $academicJobTitle) }}"
                class="px-6 pb-5 pt-3 space-y-4">
                @csrf @method('PUT')
                @include('admin.academic-job-titles.form', ['title' => $academicJobTitle])
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="btn-sipeer">{{ __('app.btn_save') }}</button>
                    <a href="{{ route('academic-job-titles.index') }}"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">{{ __('app.btn_cancel') }}</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
