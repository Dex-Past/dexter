function mostrarSubida(){

    document.getElementById("contenido").innerHTML = `
    
    <form id="formImagen" class="card p-4 bg-secondary">

        <input type="file"
        name="imagen"
        class="form-control mb-3"
        required>

        <button type="submit" class="btn btn-primary">
            Subir Imagen
        </button>

    </form>

    `;

    document.getElementById("formImagen").addEventListener("submit", function(e){

        e.preventDefault();

        let formData = new FormData(this);

        fetch("upload.php", {

            method: "POST",
            body: formData

        })

        .then(res => res.text())

        .then(data => {

            alert(data);

            this.reset();

        });

    });

}

let imagenes = [];
let index = 0;

function mostrarSlider(){

    var xhr = new XMLHttpRequest();

    xhr.open("GET", "imagenes.php", true);

    xhr.onreadystatechange = function(){

        if(xhr.readyState === 4 && xhr.status === 200){

            var data = JSON.parse(xhr.responseText);

            imagenes = data;

            index = 0;

            renderSlider();

        }

    };

    xhr.send();

}

function renderSlider(){

    if(imagenes.length === 0){

        document.getElementById("contenido").innerHTML = "No hay imágenes";

        return;

    }

    document.getElementById("contenido").innerHTML = `

    <div class="slider-wrapper">

        <button class="slider-arrow left"
        onclick="anterior()">
            ❮
        </button>

        <img id="imagenSlider"
        class="slider-full">

        <button class="slider-arrow right"
        onclick="siguiente()">
            ❯
        </button>

        <div class="slider-info">

            <h3>Galería</h3>

            <p id="contador"></p>

        </div>

        <div class="slider-actions">

            <button id="btnEditar"
            class="btn btn-warning">
                ✏ Editar
            </button>

            <button id="btnEliminar"
            class="btn btn-danger">
                🗑 Eliminar
            </button>

        </div>

    </div>

    `;

    actualizarImagen();

}

function actualizarImagen(){

    let img = imagenes[index];

    document.getElementById("imagenSlider").src = img.ruta;

    document.getElementById("contador").textContent =
    `Imagen ${index + 1} de ${imagenes.length}`;

    document.getElementById("btnEliminar").onclick = function(){

        eliminarImagen(img.id);

    };

    document.getElementById("btnEditar").onclick = function(){

        editarImagen();

    };

}

function siguiente(){

    index++;

    if(index >= imagenes.length){

        index = 0;

    }

    actualizarImagen();

}

function anterior(){

    index--;

    if(index < 0){

        index = imagenes.length - 1;

    }

    actualizarImagen();

}

function eliminarImagen(id){

    fetch("eliminar.php?id=" + id)

    .then(res => res.text())

    .then(data => {

        alert(data);

        mostrarSlider();

    });

}

function editarImagen(){

    let nuevoNombre = prompt("Nuevo nombre para la imagen:");

    if(nuevoNombre == null || nuevoNombre == ""){

        return;

    }

    let img = imagenes[index];

    fetch("editar.php?id=" + img.id + "&nombre=" + nuevoNombre)

    .then(res => res.text())

    .then(data => {

        alert(data);

        mostrarSlider();

    });

}

document.addEventListener("keydown", function(e){

    if(e.key === "ArrowRight"){

        siguiente();

    }

    if(e.key === "ArrowLeft"){

        anterior();

    }

});