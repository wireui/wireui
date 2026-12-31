@if ($required && ($mark = $requiredMark ?? config('wireui.style.required-mark')))
    <span name="form.wrapper.required" class="text-negative-600 dark:text-negative-500" aria-hidden="true">{{ WireUi::text($mark) }}</span>
@endif
