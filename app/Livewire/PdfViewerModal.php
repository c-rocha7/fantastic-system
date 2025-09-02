<?php

namespace App\Livewire;

use Livewire\Component;

class PdfViewerModal extends Component
{
    public string $pdfUrl;

    public function mount($pdfUrl)
    {
        $this->pdfUrl = $pdfUrl;
    }

    public function render()
    {
        return view('livewire.pdf-viewer-modal');
    }
}
