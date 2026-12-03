"""
Membuat model loker LockerIt dan mengekspornya ke GLB.

Jalankan salah satu:
  blender --background --python tools/blender/make_locker.py
  atau tempel di tab Scripting Blender lalu klik Run Script.

Kontrak dengan frontend: ada node bernama "Door" dengan engsel di tepi kiri depan.
"""
import os

import bmesh
import bpy
from mathutils import Vector

OUT = r"D:\2026\06_Kuliah\FrameworkProject\lockerit\public\models\locker.glb"

W, H, D, T = 1.0, 1.6, 0.8, 0.04  # lebar, tinggi, kedalaman, tebal panel (meter)

# Sumbu Blender: X lebar, Y kedalaman (depan = -Y), Z tinggi.
# Ekspor glTF mengubahnya ke Y-atas, sehingga depan (-Y) menjadi +Z di Three.js.

# --- bersihkan scene --------------------------------------------------------
for obj in list(bpy.data.objects):
    bpy.data.objects.remove(obj, do_unlink=True)
for block in (bpy.data.meshes, bpy.data.materials):
    for item in list(block):
        block.remove(item)


# --- bantuan ---------------------------------------------------------------
def to_linear(c: float) -> float:
    return c / 12.92 if c <= 0.04045 else ((c + 0.055) / 1.055) ** 2.4


def make_material(name: str, hex_color: str, roughness: float, metallic: float):
    r, g, b = (int(hex_color[i : i + 2], 16) / 255 for i in (1, 3, 5))
    mat = bpy.data.materials.new(name)
    mat.use_nodes = True
    nodes = mat.node_tree.nodes
    bsdf = nodes.get("Principled BSDF") or nodes.new("ShaderNodeBsdfPrincipled")
    out = nodes.get("Material Output") or nodes.new("ShaderNodeOutputMaterial")
    mat.node_tree.links.new(bsdf.outputs["BSDF"], out.inputs["Surface"])
    bsdf.inputs["Base Color"].default_value = (to_linear(r), to_linear(g), to_linear(b), 1.0)
    bsdf.inputs["Roughness"].default_value = roughness
    bsdf.inputs["Metallic"].default_value = metallic
    return mat


def add_box(name, size, location, material, parent=None):
    mesh = bpy.data.meshes.new(name)
    bm = bmesh.new()
    bmesh.ops.create_cube(bm, size=1.0)
    bmesh.ops.scale(bm, vec=Vector(size), verts=bm.verts)
    bm.to_mesh(mesh)
    bm.free()

    obj = bpy.data.objects.new(name, mesh)
    obj.location = Vector(location)
    obj.data.materials.append(material)
    bpy.context.scene.collection.objects.link(obj)
    if parent is not None:
        obj.parent = parent  # lokasi di atas relatif terhadap parent
    return obj


# --- material (warna dari DESIGN.md) -----------------------------------------
body = make_material("Body", "#2B2B2B", 0.55, 0.4)
inner = make_material("Inner", "#D9D9D9", 0.8, 0.0)
yellow = make_material("DoorYellow", "#FFE500", 0.45, 0.2)
handle = make_material("Handle", "#000000", 0.4, 0.6)

# --- badan loker --------------------------------------------------------------
add_box("Back", (W, T, H), (0, D / 2 - T / 2, H / 2), inner)
add_box("Left", (T, D, H), (-W / 2 + T / 2, 0, H / 2), body)
add_box("Right", (T, D, H), (W / 2 - T / 2, 0, H / 2), body)
add_box("Top", (W, D, T), (0, 0, H - T / 2), body)
add_box("Bottom", (W, D, T), (0, 0, T / 2), body)
add_box("Shelf", (W - 2 * T, D - T, T / 2), (0, 0, H * 0.55), inner)

# --- pintu: engsel di tepi kiri depan ----------------------------------------------
door = bpy.data.objects.new("Door", None)
door.empty_display_type = "PLAIN_AXES"
door.location = Vector((-W / 2, -D / 2, 0))
bpy.context.scene.collection.objects.link(door)

# lokasi anak-anak di bawah relatif terhadap engsel
add_box("DoorLeaf", (W, T, H - 0.02), (W / 2, -T / 2, H / 2), yellow, parent=door)
add_box("DoorHandle", (0.05, 0.06, 0.22), (W - 0.12, -T - 0.03, H * 0.5), handle, parent=door)

# --- ekspor -------------------------------------------------------------------------
os.makedirs(os.path.dirname(OUT), exist_ok=True)
bpy.ops.export_scene.gltf(
    filepath=OUT,
    export_format="GLB",
    export_apply=True,
    export_cameras=False,
    export_lights=False,
    export_yup=True,
)
print("Diekspor ke:", OUT)
