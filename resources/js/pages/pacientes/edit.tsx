import { useForm } from '@inertiajs/react';

export default function Edit({ paciente }) {
    const { data, setData, put } = useForm({
        nombre: paciente.nombre,
        apellido: paciente.apellido,
        telefono: paciente.telefono
    });

    const submit = (e) => {
        e.preventDefault();
        put(`/pacientes/${paciente.id}`);
    };

    return (
        <form onSubmit={submit}>
            <input value={data.nombre} onChange={e => setData('nombre', e.target.value)} />
            <input value={data.apellido} onChange={e => setData('apellido', e.target.value)} />
            <input value={data.telefono} onChange={e => setData('telefono', e.target.value)} />

            <button type="submit">Actualizar</button>
        </form>
    );
}