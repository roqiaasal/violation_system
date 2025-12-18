@extends('layouts.app')

@section('content')
<style>
    /* تحسينات الواجهة وتأكيد العرض */
    .wizard-step { 
        display: none !important; 
    }
    .wizard-step.active { 
        display: block !important; 
        animation: fadeIn 0.4s ease-in-out; 
    }
    
    .step-indicator { 
        display: flex; 
        justify-content: space-between; 
        margin-bottom: 30px; 
        position: relative; 
    }
    .step-indicator::before { 
        content: ""; 
        position: absolute; 
        top: 50%; 
        left: 0; 
        right: 0; 
        height: 2px; 
        background: #e0e0e0; 
        z-index: 1; 
        transform: translateY(-50%); 
    }
    .step-item { 
        position: relative; 
        z-index: 2; 
        background: #fff; 
        width: 40px; 
        height: 40px; 
        border-radius: 50%; 
        border: 2px solid #e0e0e0; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        font-weight: bold; 
        transition: 0.3s; 
    }
    .step-item.active { border-color: #0d6efd; background: #0d6efd; color: white; }
    .step-item.completed { border-color: #198754; background: #198754; color: white; }
    
    .student-form { transition: all 0.3s ease; background: #f8f9fa; }
    .student-form:hover { border-color: #0d6efd !important; }
    .border-dashed { border-style: dashed !important; }
    
    @keyframes fadeIn { 
        from { opacity: 0; transform: translateY(10px); } 
        to { opacity: 1; transform: translateY(0); } 
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h3 class="mb-0"><i class="fas fa-file-signature me-2"></i>إضافة مذكرة مع الطلاب</h3>
                </div>
                <div class="card-body p-4">
                    
                    <div class="step-indicator px-5">
                        <div class="step-item active" data-step="0">1</div>
                        <div class="step-item" data-step="1">2</div>
                        <div class="step-item" data-step="2">3</div>
                    </div>

                    <form id="wizardForm" method="POST" enctype="multipart/form-data" action="{{ route('wizard.final.store') }}">
                        @csrf

                        <div class="wizard-step active">
                            <h4 class="mb-4 text-secondary border-bottom pb-2">بيانات المذكرة الأساسية</h4>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">عنوان المذكرة <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="minute[title]" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">تاريخ الاجتماع <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="minute[meeting_date]" required>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">رفع المذكرة (PDF) <span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" name="minute[file_path]" accept=".pdf" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">رقم المذكرة</label>
                                    <input type="text" class="form-control" name="minute[minute_id]">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">رقم الوارد</label>
                                    <input type="text" class="form-control" name="minute[incoming_id]">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">الجهة</label>
                                    <input type="text" class="form-control" name="minute[entity]">
                                </div>
                            </div>
                        </div>

                        <div class="wizard-step">
                            <h4 class="mb-4 text-secondary border-bottom pb-2">التصنيف الأكاديمي</h4>
                            <div class="mb-3">
                                <label class="form-label">الجامعة <span class="text-danger">*</span></label>
                                <select id="university_filter" name="university_id" class="form-select" required>
                                    <option value="">اختر جامعة</option>
                                    @foreach($universities as $university)
                                        <option value="{{ $university->id }}">{{ $university->name_ar }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">الكلية <span class="text-danger">*</span></label>
                                <select id="faculty_filter" name="faculty_id" class="form-select" disabled required>
                                    <option value="">اختر كلية</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">البرامج <span class="text-danger">*</span></label>
                                <select id="program_filter" name="program_ids[]" class="form-select" multiple disabled required>
                                </select>
                                <small class="text-muted">يمكنك اختيار أكثر من برنامج (اضغط Ctrl للاختيار المتعدد)</small>
                            </div>
                        </div>

                        <div class="wizard-step">
                            <h4 class="mb-4 text-secondary border-bottom pb-2">بيانات الطلاب</h4>
                            <div id="students-container">
                                <div class="student-form border rounded p-4 mb-4 shadow-sm bg-white">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="text-primary mb-0"><i class="fas fa-user-graduate me-2"></i>بيانات الطالب (1)</h5>
                                        <button type="button" class="btn btn-outline-danger btn-sm remove-student d-none">حذف</button>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label small">الاسم الكامل <span class="text-danger">*</span></label>
                                            <input type="text" name="students[0][full_name]" class="form-control form-control-sm" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small">رقم الجلوس <span class="text-danger">*</span></label>
                                            <input type="number" name="students[0][seating_no]" class="form-control form-control-sm" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small">الرقم الوطني</label>
                                            <input type="text" name="students[0][national_id]" class="form-control form-control-sm">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label small">الجنس</label>
                                            <select name="students[0][gender]" class="form-select form-select-sm">
                                                <option value="male">ذكر</option>
                                                <option value="female">أنثى</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label small">سنة التخرج</label>
                                            <input type="number" name="students[0][academic_year]" class="form-control form-control-sm">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label small">المجموع</label>
                                            <input type="number"  name="students[0][high_school_average]" class="form-control form-control-sm">
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label small">المعدل</label>
                                            <input type="number" step="0.01" name="students[0][total_score]" class="form-control form-control-sm">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label small">نظام الدراسة</label>
                                            <select name="students[0][study_system_id]" class="form-select form-select-sm">
                                                @foreach($study_systems as $system)
                                                    <option value="{{ $system->id }}">{{ $system->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label small">نوع المخالفة</label>
                                            <select name="students[0][violation_type_id]" class="form-select form-select-sm">
                                                <option value="">اختر النوع</option>
                                                @foreach($violationTypes as $type)
                                                    <option value="{{ $type->id }}">{{ $type->name_ar }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <button type="button" id="add-student" class="btn btn-outline-success w-100 mb-4 py-2 border-dashed">
                                <i class="fas fa-plus-circle me-1"></i> إضافة طالب آخر
                            </button>
                        </div>

                        <div class="card-footer bg-white border-0 d-flex justify-content-between mt-4 p-0">
                            <button type="button" id="prevBtn" class="btn btn-secondary px-4 py-2" style="display:none;">
                                <i class="fas fa-arrow-right me-2"></i> السابق
                            </button>
                            <button type="button" id="nextBtn" class="btn btn-primary px-4 py-2">
                                التالي <i class="fas fa-arrow-left ms-2"></i>
                            </button>
                            <button type="submit" id="submitBtn" class="btn btn-success px-5 py-2" style="display:none;">
                                <i class="fas fa-save me-2"></i> حفظ كافة البيانات
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<script>
document.addEventListener("DOMContentLoaded", function() {
    const steps = document.querySelectorAll('.wizard-step');
    const indicators = document.querySelectorAll('.step-item');
    const nextBtn = document.getElementById('nextBtn');
    const prevBtn = document.getElementById('prevBtn');
    const submitBtn = document.getElementById('submitBtn');
    let currentStep = 0;

    console.log(steps);

    function updateStepUI() {
        steps.forEach((step, i) => {
            if (i === currentStep) {
                step.classList.add('active');
                step.classList.remove('d-none');
            } else {
                step.classList.remove('active');
                step.classList.add('d-none');
            }
        });

        indicators.forEach((ind, i) => {
            ind.classList.toggle('active', i === currentStep);
            ind.classList.toggle('completed', i < currentStep);
        });

        prevBtn.style.display = (currentStep === 0) ? 'none' : 'inline-block';
        
        if (currentStep === steps.length - 1) {
            nextBtn.style.display = 'none';
            submitBtn.style.display = 'inline-block';
        } else {
            nextBtn.style.display = 'inline-block';
            submitBtn.style.display = 'none';
        }
    }

    function validateCurrentStep() {
        const activeStep = steps[currentStep];
        const inputs = activeStep.querySelectorAll('input[required], select[required]');
        let isValid = true;

        inputs.forEach(input => {
            if (!input.value.trim()) {
                input.classList.add('is-invalid');
                isValid = false;
            } else {
                input.classList.remove('is-invalid');
            }
        });

        if (!isValid) {
            alert("يرجى تعبئة كافة الحقول المطلوبة المميزة بعلامة (*)");
        }
        return isValid;
    }

    nextBtn.addEventListener('click', function(e) {
        e.preventDefault();
        if (validateCurrentStep()) {
            currentStep++;
            updateStepUI();
            window.scrollTo(0, 0);
        }
    });

    prevBtn.addEventListener('click', function(e) {
        e.preventDefault();
        if (currentStep > 0) {
            currentStep--;
            updateStepUI();
        }
    });

    let studentCount = 1;
    document.getElementById('add-student').addEventListener('click', function() {
        const container = document.getElementById('students-container');
        const firstForm = container.querySelector('.student-form');
        const clone = firstForm.cloneNode(true);

        clone.querySelectorAll('input, select').forEach(input => {
            input.name = input.name.replace(/\[\d+\]/, `[${studentCount}]`);
            input.value = '';
            input.classList.remove('is-invalid');
        });

        clone.querySelector('h5').innerHTML = `<i class="fas fa-user-graduate me-2"></i>بيانات الطالب (${studentCount + 1})`;
        
        const deleteBtn = clone.querySelector('.remove-student');
        deleteBtn.classList.remove('d-none');
        deleteBtn.addEventListener('click', () => clone.remove());

        container.appendChild(clone);
        studentCount++;
    });

    
    updateStepUI();
});
</script>
