const express = require('express');
const path = require('path');
const app = express();

app.use(express.json());

app.use(express.static(''));

let estudiante = [
    {id: 1, nombre: "Juan Perez", Carrera: "Diseño Grafico"},
    {id: 2, nombre: "Pepito Perez", Carrera: "Ingenieria de Software"}
]

app.get('/estudiantes',(req, res) =>{
    res.json(estudiantes);
});

app.post('/estudiantes', (req, res)=>{
    const nuevo = {
        id: estudiantes.length > 0? estudiantes[estudiantes.length -1].id + 1: 1,
        nombre: req.body.nombre,
        carrera: req.body.carrera
    };
    estudiantes.push(nuevo);
    res.sendStatus(201).json(nuevo);
});

app.delete('/estudiantes:id', (req,res)=>{
    const id = parseInt(req.params.id);
    estudiantes = estudiantes.filter(e => e.id !== id);
    res.json({mensaje: "Estudiante Eliminado"});
});

const PORT = 3000;
app.listen(PORT, () =>{
    console.log('Servidor funcionando http://localhost:$(Port)');
});