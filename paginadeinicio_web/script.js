document.addEventListener('DOMContentLoaded', function() {

    const menuLinks = document.querySelectorAll('.main-menu a');
    const checkbox = document.getElementById('check');

    if (checkbox) {
        menuLinks.forEach(link => {
            link.addEventListener('click', function() {
                checkbox.checked = false;
            });
        });
    }

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');

            if (href !== '#' && document.querySelector(href)) {
                e.preventDefault();
                document.querySelector(href).scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });

    const formulario = document.getElementById('formulario-pedido');

    if (formulario) {
        formulario.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            fetch('guardar_pedido.php', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                console.log('Respuesta del servidor:', response);
                return response.json();
            })
            .then(data => {
                console.log('Datos JSON:', data);

                if (data.success) {

                    document.getElementById('mensaje-exito').style.display = 'block';
                    document.getElementById('formulario-pedido').style.display = 'none';

                    setTimeout(() => {

                        document.getElementById('formulario-pedido').reset();
                        document.getElementById('formulario-pedido').style.display = 'block';
                        document.getElementById('mensaje-exito').style.display = 'none';

                        const grupoTamano = document.getElementById('grupo-tamano');
                        const grupoAgrandar = document.getElementById('grupo-agrandar');
                        const previewDescuento = document.getElementById('preview-descuento');

                        if (grupoTamano) {
                            grupoTamano.style.display = 'none';
                        }

                        if (grupoAgrandar) {
                            grupoAgrandar.style.display = 'none';
                        }

                        if (previewDescuento) {
                            previewDescuento.style.display = 'none';
                        }

                    }, 3000);

                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error completo:', error);
                alert('Error al enviar el pedido');
            });
        });
    }

});
