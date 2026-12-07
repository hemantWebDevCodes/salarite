{{--
    "Get a call back" popup, shared by My Subscription, Virtual HR, HR Strategy & Setup and View All Plans.
    Kholne ke liye koi bhi button par ye attributes lagayein:
        data-bs-toggle="modal" data-bs-target="#spCallbackModal"
        data-service="Virtual HR"        (Job Posting | Virtual HR | HR Strategy & Setup)
        data-plan-name="Plan ka naam"    (optional)
--}}
@php $callbackFailed = $errors->has('contact_number') || $errors->has('service'); @endphp

<div class="modal fade sp-modal" id="spCallbackModal" tabindex="-1" aria-labelledby="spCallbackTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="sp-modal-accent"></div>
            <div class="modal-header">
                <div class="sp-modal-heading">
                    <span class="sp-modal-icon"><i class="bi bi-headset"></i></span>
                    <div>
                        <span class="sp-modal-kicker">Talk to our team</span>
                        <h2 class="modal-title" id="spCallbackTitle">{{ old('service', 'Virtual HR') }}</h2>
                    </div>
                </div>
                <button type="button" class="sp-modal-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
            </div>

            <form method="POST" action="{{ route('employer.subscription.callback') }}" id="spCallbackForm" novalidate>
                @csrf
                <input type="hidden" name="service" id="spCallbackService" value="{{ old('service', 'Virtual HR') }}">
                <input type="hidden" name="plan" id="spCallbackPlan" value="{{ old('plan') }}">
                <div class="modal-body">
                    <span class="sp-modal-plan" id="spCallbackPlanChip" @if (! old('plan')) hidden @endif>
                        <i class="bi bi-bookmark-star"></i> <span id="spCallbackPlanText">{{ old('plan') }}</span>
                    </span>
                    <p class="sp-modal-text">Leave your contact number and our team will get in touch with you about this service.</p>

                    <label for="spCallbackContact" class="sp-modal-label">Contact number</label>
                    <div class="sp-phone @if ($callbackFailed) is-invalid @endif">
                        <span class="sp-phone-code">+91</span>
                        <input type="tel" id="spCallbackContact" name="contact_number" value="{{ old('contact_number') }}"
                               inputmode="numeric" autocomplete="tel-national" maxlength="10" minlength="10" pattern="[6-9][0-9]{9}"
                               placeholder="10-digit mobile number" required>
                    </div>
                    @if ($callbackFailed)
                        <span class="sp-modal-error"><i class="bi bi-exclamation-circle-fill"></i> {{ $errors->first('contact_number') ?: $errors->first('service') }}</span>
                    @endif
                    <small class="sp-modal-hint"><i class="bi bi-lock"></i> Your number is only used to contact you about this service.</small>
                </div>
                <div class="modal-footer">
                    <a href="{{ route('employer.plans') }}" class="sp-btn sp-btn-soft"><i class="bi bi-grid"></i> View All Plans</a>
                    <div class="sp-modal-actions">
                        <button type="button" class="sp-btn sp-btn-ghost" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="sp-btn sp-btn-primary"><i class="bi bi-telephone-outbound"></i> Get a Call Back</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('spCallbackModal');
    if (!modal) return;

    var title = document.getElementById('spCallbackTitle');
    var service = document.getElementById('spCallbackService');
    var plan = document.getElementById('spCallbackPlan');
    var chip = document.getElementById('spCallbackPlanChip');
    var chipText = document.getElementById('spCallbackPlanText');
    var phone = document.getElementById('spCallbackContact');

    function setTarget(serviceName, planName) {
        title.textContent = serviceName;
        service.value = serviceName;
        plan.value = planName || '';
        chipText.textContent = planName || '';
        chip.hidden = !planName;
    }

    modal.addEventListener('show.bs.modal', function (event) {
        var t = event.relatedTarget;
        if (!t) return;
        setTarget(t.getAttribute('data-service') || 'Virtual HR', t.getAttribute('data-plan-name'));
    });
    modal.addEventListener('shown.bs.modal', function () { phone.focus(); });

    phone.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 10);
        this.closest('.sp-phone').classList.remove('is-invalid');
    });

    @if ($callbackFailed)
        setTarget(service.value || 'Virtual HR', plan.value);
        if (window.bootstrap && window.bootstrap.Modal) {
            window.bootstrap.Modal.getOrCreateInstance(modal).show();
        }
    @endif
});
</script>
@endpush
