<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateDocumentJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpWord\TemplateProcessor;

class WebHookController extends Controller
{
    public function handle(Request $request)
    {
        $clientName = $request->input('client_name', 'Default Client');
        $dealId = $request->input('deal_id', uniqid());

//        // 1. Paths
//        $templatePath = storage_path('app/templates/proposal.docx');
//        $fileName = "proposal_{$dealId}.docx";
//        $savePath = storage_path("app/generated/{$fileName}");
//
//        // 2. Load Template
//        $templateProcessor = new TemplateProcessor($templatePath);
//
//        // 3. Replace Values
//        $templateProcessor->setValues([
//            'client_name' => $clientName
//        ]);
//
//        // 1. Define the items data (normally this comes from $request)
        $items = [
            ['item_name' => 'Web Design', 'item_cost' => '$1,000'],
            ['item_name' => 'Hosting',    'item_cost' => '$200'],
            ['item_name' => 'SEO',        'item_cost' => '$500'],
        ];

//        // 2. Clone the row
//        // 'item_name' is the placeholder key found in the template row
//        // $items is the array of data
//        $templateProcessor->cloneRowAndSetValues('item_name', $items);
//
//        // 3. Add a total row (Simple text append)
//        $templateProcessor->setValue('total_cost', '$1,700');
//
//        // 4. Save
//        $templateProcessor->saveAs($savePath);
//
//        return response()->json([
//            'message' => 'Generated',
//            'file' => $fileName
//        ]);

        // Collect data
        $data = [
            'id' => uniqid(),
            'client_name' => $clientName,
            'deal_id' => $dealId,
            'items' => $items,
        ];

        // Dispatch to queue (runs in background)
        GenerateDocumentJob::dispatch($data);

        // Returns immediately!
        return response()->json(['message' => 'Document is being generated in the background.']);
    }
}
