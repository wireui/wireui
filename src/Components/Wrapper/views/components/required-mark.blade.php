@if ($required && ($mark = in_array($requiredMark, [null, true], true) ? config('wireui.style.required-mark') : $requiredMark))
    <span name="form.wrapper.required" class="text-negative-600 dark:text-negative-500" aria-hidden="true">{{ WireUi::text($mark) }}</span>
@endif
