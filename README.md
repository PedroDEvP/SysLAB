# SysLAB - Sistema Digital para el Control Estadístico Médico 🏥📊

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-00000F?style=for-the-badge&logo=mysql&logoColor=white)

Este proyecto representa mi **Proyecto de Innovación y Mejora** para optar por mi titulación en **SENATI (Promoción 2022 - 2025)**. 

## 📖 Resumen Ejecutivo

Durante mi periodo de prácticas en el Laboratorio del **Ministerio de Salud (MINSA)**, pude identificar una problemática significativa que afectaba la productividad del área, específicamente en lo relacionado con la generación de estadísticas. El antiguo sistema, basado netamente en el uso de hojas de cálculo en Excel, presentaba diversos inconvenientes, como la alta complejidad y propensión a errores humanos en la generación de reportes, la ineficiente gestión de los registros médicos y, sobre todo, los tiempos muertos durante el procesamiento de datos.

Por lo tanto, el objetivo general de este proyecto de innovación fue optimizar los tiempos en el ingreso de datos y la generación de material estadístico mediante la implementación de un **sistema web automatizado (SysLAB)**.

## 🎯 Objetivos del Proyecto

- **Reducir los tiempos muertos** en el proceso de ingreso de datos de pacientes y generación de estadísticas analíticas.
- **Desarrollar interfaces dinámicas y sencillas** para facilitar la interacción del personal médico y administrativo con el sistema.
- **Mejorar la precisión y calidad del servicio**, reduciendo el tiempo de procesamiento de información y facilitando la generación de reportes detallados para una óptima toma de decisiones informadas.

## ✨ Características Principales y Funcionalidad

El sistema ha sido desarrollado pensando en la usabilidad y la eficiencia total del laboratorio clínico:

- **Autenticación Segura y Roles:** Dos perfiles de acceso definidos (Administrador y Digitador). Las áreas de mantenimiento del sistema están restringidas para mantener la integridad de los datos.
- **Módulo de Pacientes Ágil:** Interfaz intuitiva para consultar, registrar e ingresar análisis clínicos utilizando un sistema de etiquetas moderno.
- **Dashboard Estadístico Interactivo:** Gráficos estadísticos dinámicos generados en tiempo real (distribución por edad, sexo, condición del paciente y frecuencia de análisis) utilizando *Chart.js*.
- **Reportes Institucionales Automatizados:** Exportación de historiales, recibos clínicos y resultados médicos en formato **PDF** con un diseño totalmente profesional.
- **Exportación Rápida a Excel:** Procesamiento de altos volúmenes de datos estadísticos agrupados por rangos de fechas a nivel de servidor, exportables en milisegundos mediante la librería *OpenSpout*.
- **Interfaz Moderna y Animaciones UI:** Implementado con un diseño Glassmorphism impulsado por *Tailwind CSS* y apoyado en sistema de modales y alertas amigables creados con *SweetAlert2*.

## 🛠️ Tecnologías Aplicadas en el Desarrollo

- **Backend Framework:** Laravel 12 (PHP)
- **Base de Datos:** MySQL Relacional
- **Arquitectura UI Frontend:** HTML5, CSS3, Tailwind CSS v4, JavaScript Nativo
- **Librerías de Generación:** 
  - `barryvdh/laravel-dompdf` (Para exportación de historias en PDF)
  - `openspout/openspout` (Para reportes .xlsx ultrarrápidos)
  - `Chart.js` (Gráficos lógicos)
  - `SweetAlert2` (Notificaciones de procesos y autenticaciones)

## 👤 Autor

Desarrollado enteramente como parte de mi investigación de tesis de titulación.

- **Estudiante e Investigador:** Pedro Benito Garay
- **Institución Educativa:** SENATI
- **Periodo Académico:** 2022 - 2025