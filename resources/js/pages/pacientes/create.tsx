import { useForm } from '@inertiajs/react';

export default function Create() {
    const { data, setData, post } = useForm({
        nombre: '',
        apellido: '',
        telefono: ''
    });

    const submit = (e) => {
        e.preventDefault();
        post('/pacientes');
    };

    return (
        <form onSubmit={submit}>
            <input placeholder="Nombre" onChange={e => setData('nombre', e.target.value)} />
            <input placeholder="Apellido" onChange={e => setData('apellido', e.target.value)} />
            <input placeholder="Teléfono" onChange={e => setData('telefono', e.target.value)} />

            <button type="submit">Guardar</button>
        </form>
    );
}