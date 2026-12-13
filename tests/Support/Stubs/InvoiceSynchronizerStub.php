<?php

namespace Tests\Support\Stubs;

use App\Contracts\InvoiceSynchronizer;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\Term;

class InvoiceSynchronizerStub implements InvoiceSynchronizer
{
    public int $numberOfCalls = 0;

    public function sync(Student $student, Term $term): Invoice
    {
        $this->numberOfCalls++;

        return new Invoice([
            'student_id' => $student->id,
            'term_id' => $term->id,
            'invoice_code' => 'STUB-'.$student->student_code,
            'total_amount' => 0,
            'status' => 'paid',
        ]);
    }
}
