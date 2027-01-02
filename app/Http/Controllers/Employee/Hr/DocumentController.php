<?php

namespace App\Http\Controllers\Employee\Hr;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DocumentController extends Controller
{
    public const FONTS = ['Arial', 'Georgia', 'Verdana', 'Times New Roman', 'Trebuchet MS', 'Courier New', 'Playfair Display', 'Cinzel', 'Bebas Neue', 'Anton', 'Righteous', 'Dancing Script', 'Caveat', 'Pacifico', 'Lobster'];

    private function company(): int
    {
        abort_unless(session('company_id') && session('employeeId'), 401);

        return session('company_id');
    }

    private function documents()
    {
        return DB::table('hr_documents')->where('company_id', $this->company());
    }

    private function employees()
    {
        return DB::table('employee')->where('companyId', $this->company())->where('delete', 0);
    }

    public function index(Request $request)
    {
        $salary = $request->routeIs('employee.hr.documents.salary');
        if ($request->filled('open')) {
            return redirect()->route($request->route()->getName().'.create', ['open' => $request->integer('open')]);
        }

        return response()->view('employee.hr.document_library', compact('salary'))
            ->header('Cache-Control', 'private, no-store');
    }

    public function editor(Request $request)
    {
        $company = DB::table('company')->where('id', $this->company())->first(['companyName', 'companyAddress']);
        $employees = $this->employees()->orderBy('name')->get(['id', 'name']);
        $salary = $request->routeIs('employee.hr.documents.salary.create');

        $categories = $salary ? collect() : DB::table('hr_document_categories')
            ->where('company_id', $this->company())->where('status', true)->orderBy('name')->get(['id', 'name']);

        return response()->view('employee.hr.document_center', compact('company', 'employees', 'salary', 'categories'))
            ->header('Cache-Control', 'private, no-store');
    }

    public function profile(Request $request, int $employee)
    {
        $period = $request->validate(['period' => 'required|date_format:Y-m'])['period'];
        $person = $this->employees()->where('id', $employee)->first(['name', 'joiningDate', 'roleId', 'departmentType']);
        abort_unless($person, 404);
        $scope = ['companyId' => $this->company(), 'employeeId' => $employee, 'employeeSource' => 'employee', 'delete' => 0];
        $register = DB::table('employeeregister')->where($scope)->latest('id')
            ->first(['employeeCode', 'designation', 'bankName', 'accountNumber', 'branchLocation', 'joiningDate']);
        $role = DB::table('role')->where('id', $person->roleId)->value('roleName');
        $start = $period.'-01';
        $pay = DB::table('employeesalaryrecords')->where($scope)->where('calculationStatus', 'Finalized')
            ->whereBetween('date', [$start, date('Y-m-t', strtotime($start))])
            ->selectRaw('count(*) as records, sum(payableDays) as days, sum(earnedSalary) as earned,
                sum(overtimePay) as overtime, sum(latePenalty) as penalty')->first();

        return response()->json([
            'fields' => [
                'employee' => $person->name, 'code' => $register->employeeCode ?? (string) $employee,
                'designation' => $register->designation ?? $role, 'department' => $person->departmentType,
                'joined' => $register->joiningDate ?? $person->joiningDate,
                'bank' => $register->bankName ?? '', 'branch' => $register->branchLocation ?? '',
                'account' => empty($register->accountNumber) ? '' : '**** '.substr($register->accountNumber, -4),
            ],
            'pay' => $pay,
        ])->header('Cache-Control', 'private, no-store');
    }

    public function listing(Request $request)
    {
        $kind = $request->validate(['kind' => 'sometimes|in:letter,salary'])['kind'] ?? null;
        $rows = $this->documents()->when($kind, fn ($query) => $query->where('kind', $kind))
            ->selectSub($this->employees()->select('name')->whereColumn('id', 'hr_documents.employee_id'), 'employee')
            ->orderByDesc('updated_at')->orderByDesc('id')
            ->selectSub(DB::table('hr_document_categories')->select('name')
                ->whereColumn('id', 'hr_documents.category_id')->where('company_id', $this->company()), 'category')
            ->addSelect(['id', 'kind', 'title', 'employee_id', 'is_template', 'period', 'updated_at', 'revision'])->get();

        return response()->json(['data' => $rows])->header('Cache-Control', 'private, no-store');
    }

    public function read(int $id)
    {
        $row = $this->documents()->where('id', $id)->first();
        abort_unless($row, 404);
        $row->content = json_decode($row->content);

        return response()->json($row)->header('Cache-Control', 'private, no-store');
    }

    public function save(Request $request, ?int $id = null)
    {
        // Preserve significant spaces and newlines between formatted Quill runs.
        $request->validate(['body' => 'required|string|json|max:250000', 'content' => 'required|array']);
        $request->merge(['content' => array_merge($request->input('content'), ['ops' => json_decode($request->input('body'), true)])]);
        $template = $request->boolean('is_template');
        $salary = $request->input('kind') === 'salary';
        $v = $request->validate([
            'kind' => 'required|in:salary,letter',
            'category_id' => $salary ? 'prohibited' : [
                'required', 'integer',
                \Illuminate\Validation\Rule::exists('hr_document_categories', 'id')
                    ->where('company_id', $this->company())->where('status', 1),
            ],
            'title' => 'required|string|max:160',
            'revision' => $id ? 'required|integer|min:1' : 'nullable|integer',
            'is_template' => 'required|boolean',
            'employee_id' => ($salary && ! $template ? 'required' : 'nullable').'|integer|min:1',
            'period' => ($salary && ! $template ? 'required' : 'nullable').'|date_format:Y-m',
            'content' => 'required|array:fields,style,earnings,deductions,ops,extra,logo,layout,removed,format',
            'content.format' => 'sometimes|integer|between:0,6',
            'content.removed' => 'sometimes|array|list|max:25',
            'content.removed.*' => 'required|string|distinct|in:employee,code,designation,department,joined,branch,days,lop,bank,account,uan,pan,payment,ref,company,address,heading,signer,footer,date,period',
            'content.layout' => 'sometimes|array|list|min:1|max:80',
            'content.layout.*' => 'array:type,width,text,size,bold,italic,underline,color,bg,font,align,padding,radius,gap,height,imageWidth,border,edge,src,cells,leading,tracking,transform,aspect,fit,position,opacity,corners',
            'content.layout.*.type' => 'required|in:h1,h2,p,title,description,image,divider,space,field,table,company,heading,info,body,signature,footer,pay,net,words',
            'content.layout.*.width' => 'required|in:25,33,50,66,75,100',
            'content.layout.*.cells' => 'sometimes|array|list|min:1|max:25',
            'content.layout.*.cells.*' => 'array|list|min:1|max:8',
            'content.layout.*.cells.*.*' => 'nullable|string|max:250',
            'content.layout.*.text' => 'nullable|string|max:5000',
            'content.layout.*.font' => 'nullable|in:Inherit,'.implode(',', self::FONTS),
            'content.style.font' => 'nullable|in:'.implode(',', self::FONTS),
            'content.layout.*.leading' => 'nullable|numeric|between:1,3',
            'content.layout.*.tracking' => 'nullable|numeric|between:-2,10',
            'content.layout.*.transform' => 'nullable|in:none,uppercase,lowercase,capitalize',
            'content.layout.*.aspect' => 'nullable|in:Original,1:1,4:3,16:9,3:4,2:1',
            'content.layout.*.fit' => 'nullable|in:cover,contain',
            'content.layout.*.position' => 'nullable|in:center,top,bottom,left,right',
            'content.layout.*.align' => 'nullable|in:left,right,center,justify',
            'content.layout.*.src' => ['nullable', 'string', 'max:700000', 'regex:~^data:image/(?:png|webp);base64,[A-Za-z0-9+/]+=*$~'],
            'content.logo' => ['nullable', 'string', 'max:200000', 'regex:~^data:image/png;base64,[A-Za-z0-9+/]+=*$~'],
            'content.fields' => 'present|array',
            'content.fields.*' => 'nullable|string|max:600',
            'content.style' => 'required|array',
            'content.style.*' => 'nullable|string|max:100',
            'content.ops' => 'required|array|max:2000',
            'content.ops.*' => 'array:insert,attributes',
            'content.ops.*.insert' => 'present|string|max:30000',
            'content.ops.*.attributes' => 'sometimes|array:bold,italic,underline,strike,align,list,header,color,background,size,indent',
            'content.extra' => 'present|array|max:30',
            'content.extra.*.label' => 'required|string|max:70',
            'content.extra.*.value' => 'nullable|string|max:200',
        ] + $this->layoutRules() + $this->lineRules('earnings') + $this->lineRules('deductions'));
        $employee = $template ? null : ($v['employee_id'] ?? null);
        if ($employee && ! $this->employees()->where('id', $employee)->exists()) {
            throw ValidationException::withMessages(['employee_id' => 'Choose an employee from this company.']);
        }
        $content = $v['content'];
        $content['ops'] = $request->input('content.ops');
        foreach ($content['ops'] as $op) {
            foreach ($op['attributes'] ?? [] as $attribute) {
                if (! is_scalar($attribute) || strlen((string) $attribute) > 50) {
                    throw ValidationException::withMessages(['body' => 'Unsupported formatting.']);
                }
            }
        }
        $content['fields'] = array_diff_key($request->input('content.fields'), array_flip($content['removed'] ?? []));
        $content['style'] = $request->input('content.style');
        if ($template) {
            $content['fields'] = array_intersect_key($content['fields'], array_flip(['company', 'address', 'heading', 'signer', 'footer']));
            foreach (['earnings', 'deductions', 'extra'] as $key) {
                foreach ($content[$key] as $i => $line) {
                    $content[$key][$i]['value'] = $key === 'extra' ? '' : '0';
                }
            }
        }
        $json = json_encode($content, JSON_THROW_ON_ERROR);
        abort_if(strlen($json) > 4000000, 413);
        $row = ['category_id' => $salary ? null : $v['category_id'], 'title' => $v['title'], 'kind' => $v['kind'], 'employee_id' => $employee, 'is_template' => $template,
            'period' => $template || ! $salary ? null : $v['period'], 'content' => $json, 'updated_at' => now()];
        if ($id) {
            $changed = $this->documents()->where('id', $id)->where('kind', $v['kind'])->where('is_template', $template)
                ->where('revision', $v['revision'])->update($row + ['revision' => DB::raw('revision + 1')]);
            abort_unless($changed, 409, 'This record changed. Reopen it before saving.');
            $revision = $v['revision'] + 1;
        } else {
            $id = $this->documents()->insertGetId($row + ['company_id' => $this->company(),
                'created_by' => session('employeeId'), 'created_at' => now()]);
            $revision = 1;
        }

        return response()->json(compact('id', 'revision'));
    }

    private function layoutRules(): array
    {
        $rules = [];
        foreach (['size' => 80, 'padding' => 80, 'gap' => 80, 'radius' => 80, 'border' => 4, 'height' => 350, 'imageWidth' => 100, 'opacity' => 100, 'corners' => 100] as $key => $max) {
            $rules["content.layout.*.$key"] = "nullable|integer|min:0|max:$max";
        }
        foreach (['color', 'edge', 'bg'] as $key) {
            $rules["content.layout.*.$key"] = ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'];
        }
        foreach (['bold', 'italic', 'underline'] as $key) {
            $rules["content.layout.*.$key"] = 'sometimes|boolean';
        }

        return $rules;
    }

    private function lineRules(string $key): array
    {
        return [
            "content.$key" => 'present|array|max:40',
            "content.$key.*.label" => 'required|string|max:70',
            "content.$key.*.value" => ['required', 'regex:/^\d{1,9}(\.\d{1,2})?$/'],
        ];
    }

    public function destroy(Request $request, int $id)
    {
        abort_unless($this->documents()->where('id', $id)->where('revision', $request->integer('revision'))->delete(), 409);

        return response()->noContent();
    }
}
