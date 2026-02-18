<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;

class DocumentController extends Controller
{
    public function createSimple()
    {
        // 1. Create a new PHPWord object
        $phpWord = new PhpWord();

        // 2. Add a section to the document
        $section = $phpWord->addSection();

        // 3. Add text to the section
        $section->addText('Hello World!');
        $section->addText('Date: ' . date('Y-m-d'));

        // 4. Write the file to memory (or a temp file)
        // We use 'Word2007' for .docx format
        $objWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');

        // 5. Stream the file to the browser
        return response()->stream(
            function () use ($objWriter) {
                $objWriter->save('php://output');
            },
            200,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'Content-Disposition' => 'attachment; filename="hello_world.docx"',
            ]
        );
    }
}
