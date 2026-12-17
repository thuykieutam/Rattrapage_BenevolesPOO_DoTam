<?php

class View{
    // attribut
    // construct
    // getter setter
    // methods
    public function displayHeader(): View
    {
        echo ('<!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Rattrapage Bénévole PHP POO</title>
        </head>
        <body>
            <header> 
            </header>');
        return $this;
    }

    public function displayMain(): View
    {   
        echo ('<main> 
        <p> Page en construction </p>
        </main>');
        return $this;
    }

    public function displayFooter(): View
    {
        echo ('<footer>
        </footer>
        </body>
        </html>');
        return $this;
    }

    public function displayAll(): View
    {
        $this->displayHeader();
        $this->displayMain();
        $this->displayFooter();
        return $this;
    }

} 
