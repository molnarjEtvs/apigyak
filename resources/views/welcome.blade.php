<!doctype html>
<html lang="hu">

<head>
    <title>Title</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
</head>

<body>
    <header>
      Szinkron vs Asyncron bemutatás
    </header>
    <main>

        <div class="container">
            <div class="row">
                <div class="col-6">
                    <div class="text-center">
                        Szinkron (egymás után)
                        <button type="button" class="btn w-100 btn-success mb-2" onclick="napiRoutine();">Indítás</button>
                        <div id="szinron_1" class="rounded border mb-2 p-3 szinkronos"></div>
                        <div id="szinron_2" class="rounded border mb-2 p-3 szinkronos"></div>
                        <div id="szinron_3" class="rounded border mb-2 p-3 szinkronos"></div>
                        <div id="szinron_4" class="rounded border mb-2 p-3 szinkronos"></div>
                        <div id="szinron_5" class="rounded border mb-2 p-3 szinkronos"></div>
                    </div>
                </div>
                <div class="col-6">
                        <div class="text-center">
                            ASzinkron (egyszerre)
                            <button type="button" class="btn w-100 btn-primary mb-2" onclick="rendelesek();">Indítás</button>
                            <div id="aszinron_1" class="rounded border mb-2 p-3  aszinkronos"></div>
                            <div id="aszinron_2" class="rounded border mb-2 p-3 aszinkronos"></div>
                            <div id="aszinron_3" class="rounded border mb-2 p-3 aszinkronos"></div>
                            <div id="aszinron_4" class="rounded border mb-2 p-3  aszinkronos"></div>
                            <div id="aszinron_5" class="rounded border mb-2 p-3 aszinkronos"></div>
                        </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="text-center">
                        <h2>Sörök (idegen API)</h2>
                        <button type="button" onclick="sorokKisrolas();" class="btn btn-light w-100">Mutasd a söröket</button>
                        <div id="sorLista"></div>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous">
    </script>



<script>
    async function szinkronMuvelet1(ido,uzenet,blokkName){
        const blokk = document.getElementById(blokkName);
        blokk.innerHTML = "Művelet megkezdve";
        const response = await fetch(`./api/szinkron/${ido}/${uzenet}`);
        const data = await response.json();
        blokk.innerHTML = data.msg;
        return data;
    }

    async function napiRoutine() {
        document.querySelectorAll('.szinkronos').forEach(elem => {
            elem.innerHTML = ''; 
        });
        const valasz1 = await szinkronMuvelet1(2, "Felkeltem","szinron_1");
        const valasz2 = await szinkronMuvelet1(2, "Fogat mostam","szinron_2");
        const valasz3 = await szinkronMuvelet1(3, "Reggeliztem","szinron_3");
        const valasz4 = await szinkronMuvelet1(4, "Felöltöztem","szinron_4");
        const valasz5 = await szinkronMuvelet1(1, "Elindultam","szinron_5");   
    }

    async function rendelesek() {
        document.querySelectorAll('.aszinkronos').forEach(elem => {
            elem.innerHTML = ''; 
        });
        const valasz1 =  szinkronMuvelet1(3, "Cappucino","aszinron_1");
        const valasz2 =  szinkronMuvelet1(2, "Kávé","aszinron_2");
        const valasz3 =  szinkronMuvelet1(3, "Ice Latte","aszinron_3");
        const valasz4 =  szinkronMuvelet1(1, "Víz","aszinron_4");
        const valasz5 =  szinkronMuvelet1(4, "Pizza","aszinron_5");   
    }


    async function sorok(){
        const response = await fetch("https://api.sampleapis.com/beers/ale");
        const data = await response.json();
        return data;
    }

    async function sorokKisrolas(){
        const tarolo = document.getElementById("sorLista");
        const beers = await sorok();
        beers.forEach(elem =>{
            tarolo.innerHTML += "<p>"+elem.name+"</p>";
        });
    }
</script>
</body>

</html>
