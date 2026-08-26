<?php
class UniqueFiles {
    public function getFolderNames($names): array{
        $used = [];
        $result = [];

        foreach($names as $name){
            $original = $name;
            $suffix = 1;
            while(isset($used[$name])){
                $name = $original . "(" . $suffix . ")" ;
                $suffix++;
            }

            $used[$name] = true;
            $result[] = $name;
        }
        return $result;
    }
}

$res = new UniqueFiles();
$newRes = $res->getFolderNames(["kaido", "gta", "pubg", "gta", "pubg", "codm", "pubg", "pubg", "kaido"]);
print_r($newRes);


?>