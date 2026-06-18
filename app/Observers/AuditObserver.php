<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

class AuditObserver
{
    public function created(Model $model): void
    {
        $this->log('created', $model, null, $model->getAttributes());
    }

    public function updated(Model $model): void
    {
        $this->log('updated', $model, $model->getOriginal(), $model->getChanges());
    }

    public function deleted(Model $model): void
    {
        $this->log('deleted', $model, $model->getAttributes(), null);
    }

    public function restored(Model $model): void
    {
        $this->log('restored', $model, null, $model->getAttributes());
    }

    private function log(string $action, Model $model, ?array $old, ?array $new): void
    {
        // لا نسجل أعمدة التايم ستامب لتقليل الضجيج في السجل
        $ignored = ['updated_at', 'created_at'];

        if ($old) {
            $old = collect($old)->except($ignored)->toArray();
        }

        if ($new) {
            $new = collect($new)->except($ignored)->toArray();
        }

        // تجاهل تحديثات لم يتغير فيها أي شيء فعلي (بعد استثناء التايم ستامب)
        if ($action === 'updated' && empty($new)) {
            return;
        }

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'auditable_type' => get_class($model),
            'auditable_id' => $model->getKey(),
            'old_values' => $old,
            'new_values' => $new,
            'ip_address' => request()?->ip(),
        ]);
    }
}
