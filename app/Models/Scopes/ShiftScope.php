<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use App\Models\ShiftMaster;

class ShiftScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        if (auth()->check()) {
            $user = auth()->user();
            
            if ($user->hasRole('Super Admin') || $user->hasRole('Supervisor Incharge') || $user->hasRole('Admin') || $user->hasRole('Administrator')) {
                return;
            }

            if ($user->hasRole('Supervisor') && $user->shift_id) {
                $shift = ShiftMaster::find($user->shift_id);
                if ($shift) {
                    // Match the shift string, which might be "Shift A" or "Shift A (09:00-13:00)"
                    $builder->where('shift', 'LIKE', '%' . $shift->shift_name . '%');
                } else {
                    // Safety fallback if no shift exists
                    $builder->where('id', 0);
                }
            }
        }
    }
}
