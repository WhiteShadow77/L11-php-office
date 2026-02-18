<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use PhpOffice\PhpWord\TemplateProcessor;

class GenerateDocumentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function handle()
    {
        $templateProcessor = new TemplateProcessor(storage_path('app/templates/proposal.docx'));

        $templateProcessor->setValues([
            'client_name' => $this->data['client_name']
        ]);

        $templateProcessor->cloneRowAndSetValues('item_name', $this->data['items']);

        $templateProcessor->setValue('total_cost', '$1,700');

        $templateProcessor->saveAs(storage_path('app/generated/job_' . $this->data['id'] . '.docx'));
    }
}
