<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Ca đã đăng ký (mỗi người 1 ca / ngày)
        Schema::create('shift_registrations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->date('work_date');
            $t->string('shift', 30);   // VD: "07:30 - 16:30"
            $t->string('mode', 40);
            $t->timestamps();
            $t->unique(['user_id', 'work_date']);
        });

        // Chấm công (mỗi người 1 lượt / ngày). Giờ do SERVER ghi, không lấy từ điện thoại.
        Schema::create('attendances', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->date('work_date');
            $t->string('project', 50)->nullable();
            $t->string('shift', 60);
            $t->boolean('is_outside_shift')->default(false);
            $t->string('mode', 40);
            $t->text('note')->nullable();
            $t->dateTime('check_in_at');
            $t->dateTime('check_out_at')->nullable();
            $t->string('checkout_kind', 20)->nullable();      // null | 'Bổ sung'
            $t->unsignedInteger('late_minutes')->default(0);
            $t->unsignedInteger('early_minutes')->default(0);
            $t->unsignedInteger('minutes')->default(0);        // tổng phút làm
            $t->double('lat');
            $t->double('lon');
            $t->unsignedInteger('accuracy')->nullable();
            $t->text('address')->nullable();
            $t->text('checkout_address')->nullable();
            $t->text('photos')->nullable();                    // JSON {"in": path, "out": path}
            $t->timestamps();
            $t->unique(['user_id', 'work_date']);
            $t->index('work_date');
        });

        // Yêu cầu chờ manager duyệt: làm ngoài ca (tự tạo khi check-in) / bổ sung check-out
        Schema::create('requests', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('attendance_id')->constrained()->cascadeOnDelete();
            $t->string('type', 20);                            // 'outside' | 'adjust'
            $t->string('status', 20)->default('waiting');      // waiting | approved | rejected
            $t->time('checkout_time')->nullable();             // giờ ra đề nghị (type = adjust)
            $t->text('reason')->nullable();
            $t->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $t->dateTime('reviewed_at')->nullable();
            $t->text('review_note')->nullable();
            $t->timestamps();
            $t->index(['status', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('requests');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('shift_registrations');
    }
};