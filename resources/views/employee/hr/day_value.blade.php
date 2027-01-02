@php($value=$day['values'][$i])
@if($i===8 && $value)
    <button type="button" class="day-punch" data-punch="{{ $day['punches'] }}" title="Show punches">{{ $value }}</button>
@else
    <span @class(['day-state'=>$i===0,'day-full'=>$i===0 && str_starts_with($value,'Full Day'),'day-off'=>$i===0 && in_array($value,['Week Off','Holiday']),'day-out'=>$i===4 && $day['early'],'day-red'=>in_array($value,['Absent','Incomplete']),'day-warn'=>in_array($i,[1,2]) && $value!=='—','text-muted'=>$value==='—'])>{{ in_array($i,[1,2]) ? preg_replace('/^0h 0?/', '', $value) : $value }}</span>
@endif
