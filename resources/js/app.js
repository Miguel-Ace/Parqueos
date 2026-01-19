import { driver as Driver} from "driver.js";
import "driver.js/dist/driver.css";

const hash = window.location.hash;
const isMobile = window.innerWidth < 1280;

// SOLUCIÓN CLAVE: Agregar clase CONDICIONALMENTE
if (isMobile) {
    document.querySelector('#btnToggleAside')?.classList.add('btnToggleAsideMovil');
}

const arreglos = [
    {element: '.btnToggleAsideMovil', popover: {title: 'Botón de menú', description: 'Aquí puedes expandir/colapsar el menú lateral'}, presionar: [true, ['onNextClick']], movil: true},
    {element: '#aside', popover: {title: 'Menú lateral', description: 'Esta interfaz organiza las funcionalidades en secciones principales, permitiendo al usuario navegar entre: Gráficos y estadísticas, Configuración administrativa, Gestión de datos y Configuración personal y del sistema'}, presionar: [false], movil: false},
    {element: '#logoApp', popover: {title: 'Logo', description: 'Aqui se muestra el logo y nombre de la empresa'}, presionar: [false], movil: false},
]

if (hash && hash === '#demo') {
    const driver = Driver({
        steps: arreglos.map(item => {
            if (item.movil && document.querySelector(item.element) != null) {
                return {
                    element: item.element,
                    popover: {
                        title: "Botón de menú",
                        description: "Aquí puedes expandir/colapsar el menú lateral",
                        onNextClick: () => {
                            const btnToggleAside = document.querySelector('.btnToggleAsideMovil')
                            btnToggleAside.click()
                            driver.moveNext();
                        }
                    }
                }
            }else{
                return {
                    element: item.element,
                    popover: {
                        title: item.popover.title,
                        description: item.popover.description,
                    }
                }
            }
        })
    })
    
    driver.drive()
}

// [
//     {
//         element: ".btnToggleAsideMovil", // Paso anterior: el botón
//         popover: {
//             title: "Botón de menú",
//             description: "Aquí puedes expandir/colapsar el menú lateral",
//             onNextClick: () => {
//                 const btnToggleAside = document.querySelector('.btnToggleAsideMovil')
//                 btnToggleAside.click()
//                 driver.moveNext();
//             }
//         }
//     },
//     {
//         element: "#aside",
//         popover: {
//             title: "Menú lateral",
//             description: "Esta interfaz organiza las funcionalidades en secciones principales, permitiendo al usuario navegar entre: Gráficos y estadísticas, Configuración administrativa, Gestión de datos y Configuración personal y del sistema",
//         }
//     },
//     {
//         element: "#logoApp",
//         popover: {
//             title: "Logo",
//             description: "Aqui se muestra el logo y nombre de la empresa"
//         }
//     },
// ]