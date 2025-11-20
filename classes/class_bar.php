<?php
    class Bar {
        private array $tables = [], $reservedTables = [], $occupiedTables = [];
        private string $name;
        private const ITS_FULL = "Lo siento, estamos completos." . PHP_EOL;
        private const ASK_PEOPLE = "¿Quiere realizar una reserva? Dígame para cuántas personas." . PHP_EOL;
        private const ASK_CLIENT = "¿Ha hecho una reserva?";
        private const NO_TABLES = "Lo siento, no tenemos mesa para vosotros." . PHP_EOL;
        private const ASK_NAME = "¿A qué nombre?" . PHP_EOL;
        private const ASK_NUMBER = "¿Y número de teléfono?" . PHP_EOL;
        private const ITS_OK = "Ok, pues ya tienes mesa, ";

        public function __construct(string $name) {
            $this->name = $name;
        }

        public function getName() : string {
            return "Bar " . $this->name;
        }

        public function addTables(Table ...$tables) :void {
            foreach($tables as $index => $table){
                $this->tables[$index] = clone $table;
            }
        }
        
        public function getTables() : array {
            return $this->tables;
        }

        public function reserveProcess() {
            echo $this->getName() . "." . PHP_EOL;

            if(!$this->checkFreeTables()) {
                echo self::ITS_FULL;
                return;
            }

            $numPeople = $this->askForPeopleNumber();
            $tableIndex = $this->asignTableTo($numPeople);

            if($tableIndex < 0) {
                echo self::NO_TABLES;
                return;
            }

            $reserveName = $this->askForReserveName();
            $phoneNumber = $this->askForPhoneNumber();
            $this->tables[$tableIndex]->makeReserved($reserveName, $phoneNumber);

            $this->reservedTables[] = $this->tables[$tableIndex];
            
            echo self::ITS_OK . $reserveName . PHP_EOL;
            print_r($this->tables);
            print_r($this->reservedTables);
        }

        public function goToBar() : void {
            echo $this->getName() . ". " . self::ASK_CLIENT . PHP_EOL;

            if(empty($this->reservedTables)) {
                echo "Mmm lo siento, no tenemos ninguna reserva hecha." . PHP_EOL;
                return;
            }

            $clientName = $this->askForReserveName();
            $this->lookForNameInReservedTables($clientName);
            
            print_r($this->reservedTables);
        }

        private function askForPeopleNumber() : int {
            echo self::ASK_PEOPLE;
            do {
                $numPeople = strval(readline());
                if(!is_numeric($numPeople)) {
                    echo "Lo siento, necesito un número de personas para la reserva.";
                    $numPeople = 0;
                }
            } while ($numPeople < 1);
            return $numPeople;
        }

        private function askForReserveName() : string {
            do {
                $reserveName = strtolower(readline(self::ASK_NAME));
                if(ctype_digit($reserveName)) {
                    echo "Lo siento, necesito un nombre apropiado para la reserva.";
                    $reserveName = 0;
                }
            } while ($reserveName === '');
            return $reserveName;
        }

        private function askForPhoneNumber() : string {
            $phoneNumber = readline(self::ASK_NUMBER);
            if(strlen($phoneNumber) != 9 || !ctype_digit($phoneNumber)) {
                do {
                    $phoneNumber = readline("Lo siento, deme un número de teléfono de 9 cifras.");
                } while (strlen($phoneNumber) != 9 || !ctype_digit($phoneNumber));
            }
            return $phoneNumber;
        }

        private function checkFreeTables() : bool {
            foreach($this->tables as $table) {
                if(!$table->isReserved()){
                    return true;
                }
            }
            return false;
        }
        
        private function asignTableTo(int $numPeople) : int {
            foreach($this->tables as $index => $table) {
                if($table->isReserved()){
                    continue;
                }
                if($table->checkTableSize($numPeople)) {
                    return $index;
                }
            }
            return -1;
        }

        private function lookForNameInReservedTables(string $clientName) : void {
            $numberTablesName = 0;
            foreach($this->reservedTables as $table) {
                if($clientName == $table->getReserveName()){
                    $numberTablesName++;
                }
            }

            if($numberTablesName == 0) {
                echo "Lo siento, no tenemos ninguna reserva con ese nombre" . PHP_EOL;
                return;
            } else if ($numberTablesName > 1) {
                $numberPhone = readline("¿Y su número de teléfono?");
                $reserveID = $this->getReservedTableIdByPhone($numberPhone);
            } else {
                $reserveID = $this->getReservedTableIdByName($clientName);
            }

            if($reserveID >= 0) {
                echo "Sí, tenemos su mesa preparada. Por aquí." . PHP_EOL;
                array_splice($this->reservedTables, $reserveID, 1);
                return;
            }
        }

        private function getReservedTableIdByName(string $clientName) : int {
            foreach($this->reservedTables as $idReserve => $table) {
                if ($clientName == $table->getReserveName()) {
                    return $idReserve;
                }
            }
            return -1;
        }

        private function getReservedTableIdByPhone(string $numberPhone) : int {
            foreach($this->reservedTables as $idReserve => $table) {
                if($numberPhone == $table->getReserveNumber()) {
                    return $idReserve;
                } 
            }
            return -1;
        }

        
        public function showBarState() : void {
            echo "El bar " . $this->getName() . " tiene las siguientes mesas: ";
            $this->listTables() . PHP_EOL;
        }
        
        private function listTables() : void {
            echo PHP_EOL;
            foreach($this->tables as $index => $table){
                echo "-Mesa #" . ($index + 1) . ": " . $table->getChairsNumber() . " sillas, " . $table->showTableState() . PHP_EOL;
            }
        }
    }
?>