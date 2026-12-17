<?php

class ViewHome extends View 
{

    private string $message = "";
    private array $datas = [];
      /**
     * Get the value of datas
     *
     * @return datas
     */
    public function getDatas(): array {
        return $this->datas;
    }

    /**
     * Set the value of datas
     *
     * @param datas $datas
     *
     * @return self
     */
    public function setDatas(array $datas): self {
        $this->datas= $datas;
        return $this;
    }

    /**
     * Get the value of message
     *
     * @return string
     */
    public function getMessage(): string {
        return $this->message;
    }

    /**
     * Set the value of message
     *
     * @param string $message
     *
     * @return self
     */
    public function setMessage(string $message): self {
        $this->message = $message;
        return $this;
    }
    
    //methods
    public function displayMain(): View
    {
        
        echo (
        '<main> 
            <form method="post">
                <label>Nom:<input type="text" name="nom"></label>  
                <label>Email: <input type="email" name="email"></label>   
                <label>Mot de passe: <input type="password" name="password"></label>
                <input type="submit" name="submit">
            </form>');
         $datas = $this->getDatas();

    if (empty($datas)) {
        echo '<p>Aucun bénévole inscrit.</p>';
    } else {
        $values = "";
        foreach ($datas as $tab) {
            $values .= "<li>{$tab['nom']} : {$tab['email']}</li>";
        }
        echo '<ul>' . $values . '</ul>';
    }

    echo $this->message;

        echo (
        '</main>');
        return $this; 
    }

}

